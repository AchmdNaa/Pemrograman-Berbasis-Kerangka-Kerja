<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Penerbitan e-ticket (PRD 4.6) dan validasi QR / check-in (PRD 4.7, 11.4).
 */
class TicketService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Terbitkan 1 e-ticket per kuantitas. Dipanggil di DALAM transaksi pembayaran.
     * Idempotent: kalau tiket booking ini sudah ada, tidak membuat lagi.
     */
    public function issueForBooking(int $bookingId): int
    {
        $booking = $this->db->table('bookings')->where('id', $bookingId)->get()->getRowArray();
        $items   = $this->db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();

        $existing = $this->db->table('e_tickets')
            ->whereIn('booking_item_id', array_column($items, 'id') ?: [0])
            ->countAllResults();
        if ($existing > 0) {
            return 0;
        }

        $now = date('Y-m-d H:i:s');
        $n   = 0;
        foreach ($items as $item) {
            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $this->db->table('e_tickets')->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => 'ET-' . strtoupper(bin2hex(random_bytes(5))),
                    'attendee_name'   => $booking['contact_name'],
                    'attendee_email'  => $booking['contact_email'],
                    // Token QR: 32 byte acak (256 bit) -> praktis mustahil ditebak/dipalsukan.
                    // Isi QR HANYA token ini, data lain dicek di server.
                    'qr_token'        => bin2hex(random_bytes(32)),
                    'status'          => 'Valid',
                    'issued_at'       => $now,
                ]);
                $n++;
            }
        }

        return $n;
    }

    /** Query dasar e-ticket lengkap dengan info event & kategori */
    public function baseQuery()
    {
        return $this->db->table('e_tickets t')
            ->select('t.*, b.booking_code, b.user_id, b.status AS booking_status, b.event_id,
                      e.event_name, e.event_date, e.start_time, e.end_time, e.venue, e.address,
                      tc.ticket_name')
            ->join('booking_items bi', 'bi.id = t.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id');
    }

    public function forUser(int $userId): array
    {
        return $this->baseQuery()->where('b.user_id', $userId)->orderBy('t.issued_at', 'DESC')->get()->getResultArray();
    }

    /** Cari tiket milik user tertentu (cegah IDOR: user A buka tiket user B) */
    public function findForUser(string $ticketCode, int $userId): ?array
    {
        return $this->baseQuery()->where(['t.ticket_code' => $ticketCode, 'b.user_id' => $userId])->get()->getRowArray();
    }

    /**
     * Validasi QR saat check-in.
     *
     * @return array{ok: bool, message: string, ticket?: array}
     */
    public function checkIn(string $token, int $eventId, int $officerId): array
    {
        $token = strtolower(trim($token));
        // Validasi format dulu: token pasti 64 hex. Input aneh langsung ditolak.
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return ['ok' => false, 'message' => 'Format QR tidak dikenali (bukan tiket TIKETIN).'];
        }

        $ticket = $this->baseQuery()->where('t.qr_token', $token)->get()->getRowArray();

        if (! $ticket) {
            return ['ok' => false, 'message' => 'Tiket TIDAK DITEMUKAN / palsu.'];
        }
        if ((int) $ticket['event_id'] !== $eventId) {
            return ['ok' => false, 'message' => "Tiket ini untuk event lain ({$ticket['event_name']}).", 'ticket' => $ticket];
        }
        if ($ticket['booking_status'] !== 'Paid') {
            return ['ok' => false, 'message' => 'Pembayaran tiket belum lunas.', 'ticket' => $ticket];
        }
        if ($ticket['status'] === 'Cancelled') {
            return ['ok' => false, 'message' => 'Tiket sudah DIBATALKAN.', 'ticket' => $ticket];
        }

        // UPDATE bersyarat (atomic): hanya sukses kalau status masih Valid.
        // Kalau 2 petugas scan tiket yang sama di detik yang sama, cuma 1 yang affectedRows = 1.
        $this->db->transBegin();
        $this->db->query("UPDATE e_tickets SET status = 'Used' WHERE id = ? AND status = 'Valid'", [$ticket['id']]);

        if ($this->db->affectedRows() !== 1) {
            $this->db->transRollback();
            $last = $this->db->table('check_ins')->where('e_ticket_id', $ticket['id'])->orderBy('id', 'DESC')->get()->getRowArray();

            return ['ok' => false, 'message' => 'Tiket SUDAH DIGUNAKAN' . ($last ? " pada {$last['checkin_time']}" : '') . '.', 'ticket' => $ticket];
        }

        $this->db->table('check_ins')->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => $officerId,
            'checkin_time' => date('Y-m-d H:i:s'),
            'status'       => 'success',
        ]);
        $this->db->transCommit();

        model(ActivityLogModel::class)->log('ticket.checkin', "Check-in {$ticket['ticket_code']}", $officerId);
        $ticket['status'] = 'Used';

        return ['ok' => true, 'message' => 'Check-in BERHASIL. Silakan masuk.', 'ticket' => $ticket];
    }
}
