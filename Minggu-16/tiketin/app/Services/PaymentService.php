<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use CodeIgniter\Database\BaseConnection;
use Config\Tiketin;
use RuntimeException;

/**
 * Pembayaran + webhook/callback payment gateway (PRD 4.5, 11.5).
 *
 * Karena latihan ini belum pakai payment gateway asli (Midtrans/Xendit/dll),
 * dibuat format webhook generik:
 *   POST /webhooks/payment
 *   Header  X-Signature: hex(HMAC-SHA256(raw_body, webhookSecret))
 *   Body    {"event_id":"evt_xxx","reference":"PAY-xxx","status":"paid|failed|expired","amount":105000}
 * Pola ini sama dengan gateway asli: verifikasi signature -> cocokkan data -> idempotent.
 */
class PaymentService
{
    public const METHODS = [
        'virtual_account' => 'Virtual Account',
        'qris'            => 'QRIS',
        'ewallet'         => 'E-Wallet',
        'bank_transfer'   => 'Transfer Bank',
        'manual'          => 'Konfirmasi Manual (diverifikasi admin)',
    ];

    private BaseConnection $db;
    private Tiketin $config;

    public function __construct(?BaseConnection $db = null, ?Tiketin $config = null)
    {
        $this->db     = $db ?? db_connect();
        $this->config = $config ?? config(Tiketin::class);
    }

    /** Buat percobaan pembayaran baru untuk booking milik user. */
    public function create(string $bookingCode, int $userId, string $method): array
    {
        if (! array_key_exists($method, self::METHODS)) {
            throw new RuntimeException('Metode pembayaran tidak valid.');
        }

        $booking = $this->db->table('bookings')
            ->where(['booking_code' => $bookingCode, 'user_id' => $userId]) // cek kepemilikan
            ->get()->getRowArray();

        if (! $booking || $booking['status'] !== 'Pending' || $booking['expired_at'] < date('Y-m-d H:i:s')) {
            throw new RuntimeException('Booking tidak bisa dibayar (sudah lunas / kedaluwarsa).');
        }

        $now     = date('Y-m-d H:i:s');
        $payment = [
            'booking_id'        => $booking['id'],
            'payment_reference' => 'PAY-' . strtoupper(bin2hex(random_bytes(8))),
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'], // nominal dari DB, bukan dari form
            'payment_status'    => 'Pending',
            'created_at'        => $now,
            'updated_at'        => $now,
        ];
        $this->db->table('payments')->insert($payment);
        $payment['id'] = (int) $this->db->insertID();

        return $payment;
    }

    public function sign(string $rawBody): string
    {
        return hash_hmac('sha256', $rawBody, $this->config->webhookSecret);
    }

    /**
     * Proses notifikasi dari payment gateway.
     *
     * @return array{http: int, status: string}
     */
    public function handleNotification(string $rawBody, string $signature): array
    {
        $data = json_decode($rawBody, true);
        if (! is_array($data) || empty($data['event_id']) || empty($data['reference']) || empty($data['status'])) {
            return ['http' => 400, 'status' => 'invalid_payload'];
        }

        // 1) Verifikasi signature. hash_equals = perbandingan constant-time (cegah timing attack).
        $signatureValid = $signature !== '' && hash_equals($this->sign($rawBody), strtolower($signature));

        if (! $signatureValid) {
            // Tetap dicatat untuk audit/investigasi, tapi pakai ID acak supaya request palsu
            // tidak bisa "mengklaim" event_id asli dari gateway (unique key).
            $this->db->table('payment_logs')->insert([
                'payment_id'       => null,
                'gateway_event_id' => 'invalid_' . bin2hex(random_bytes(8)),
                'payload'          => mb_substr($rawBody, 0, 10000),
                'signature_valid'  => 0,
            ]);

            return ['http' => 401, 'status' => 'invalid_signature'];
        }

        // 2) Idempotency: event yang sama (retry dari gateway / replay attacker) cuma diproses sekali
        $existing = $this->db->table('payment_logs')->where('gateway_event_id', $data['event_id'])->get()->getRowArray();
        if ($existing && $existing['processed_at']) {
            return ['http' => 200, 'status' => 'already_processed'];
        }

        $payment = $this->db->table('payments')->where('payment_reference', $data['reference'])->get()->getRowArray();

        // 3) Simpan log callback untuk audit
        if (! $existing) {
            $this->db->table('payment_logs')->insert([
                'payment_id'       => $payment['id'] ?? null,
                'gateway_event_id' => mb_substr((string) $data['event_id'], 0, 100),
                'payload'          => $rawBody,
                'signature_valid'  => 1,
            ]);
        }
        $logId = $existing['id'] ?? (int) $this->db->insertID();

        if (! $payment) {
            return ['http' => 404, 'status' => 'payment_not_found'];
        }

        $result = match ($data['status']) {
            'paid'    => $this->markPaid($payment['id'], (int) round((float) ($data['amount'] ?? 0))),
            'failed'  => $this->markFinal($payment['id'], 'Failed'),
            'expired' => $this->markFinal($payment['id'], 'Expired'),
            default   => ['http' => 400, 'status' => 'unknown_status'],
        };

        if ($result['http'] === 200) {
            $this->db->table('payment_logs')->where('id', $logId)->update(['processed_at' => date('Y-m-d H:i:s')]);
        }

        return $result;
    }

    /**
     * Verifikasi pembayaran manual oleh admin/organizer (matriks PRD: "Verifikasi pembayaran").
     * Memakai markPaid() yang sama dengan webhook, jadi aturan stok & penerbitan tiket identik.
     */
    public function verifyManual(int $paymentId, bool $approve, int $actorId): array
    {
        $payment = $this->db->table('payments')->where(['id' => $paymentId, 'payment_method' => 'manual'])->get()->getRowArray();
        if (! $payment || $payment['payment_status'] !== 'Pending') {
            return ['http' => 409, 'status' => 'not_pending'];
        }
        model(ActivityLogModel::class)->log('payment.manual_' . ($approve ? 'approve' : 'reject'), "Payment {$payment['payment_reference']}", $actorId);

        return $approve
            ? $this->markPaid($paymentId, (int) round((float) $payment['amount']))
            : $this->markFinal($paymentId, 'Failed');
    }

    /**
     * Pending -> Paid, reserved -> sold, terbitkan e-ticket. Semua dalam 1 transaksi.
     */
    private function markPaid(int $paymentId, int $amount): array
    {
        $this->db->transBegin();

        try {
            // Kunci baris payment & booking (FOR UPDATE) -> 2 callback paralel tidak bisa lolos dua-duanya
            $payment = $this->db->query('SELECT * FROM payments WHERE id = ? FOR UPDATE', [$paymentId])->getRowArray();
            if ($payment['payment_status'] === 'Paid') {
                $this->db->transRollback();

                return ['http' => 200, 'status' => 'already_paid'];
            }

            $booking = $this->db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$payment['booking_id']])->getRowArray();

            // Cocokkan nominal (PRD 11.5). Bandingkan dalam integer rupiah.
            if ($amount !== (int) round((float) $booking['total_amount'])) {
                $this->db->transRollback();

                return ['http' => 422, 'status' => 'amount_mismatch'];
            }
            // Transisi sah hanya dari Pending yang belum expired.
            // Booking lain: satu booking cuma boleh diselesaikan 1 pembayaran sukses (PRD 8.3).
            if ($booking['status'] !== 'Pending' || $booking['expired_at'] < date('Y-m-d H:i:s')) {
                $this->db->transRollback();

                // Di sistem nyata: uang sudah masuk tapi booking expired -> proses refund manual/otomatis.
                return ['http' => 409, 'status' => 'booking_not_payable'];
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('payments')->where('id', $paymentId)
                ->update(['payment_status' => 'Paid', 'paid_at' => $now, 'updated_at' => $now]);
            $this->db->table('bookings')->where('id', $booking['id'])
                ->update(['status' => 'Paid', 'updated_at' => $now]);
            // Percobaan bayar lain yang masih pending untuk booking ini -> Failed
            $this->db->table('payments')->where(['booking_id' => $booking['id'], 'payment_status' => 'Pending'])
                ->update(['payment_status' => 'Failed', 'updated_at' => $now]);

            // Pindahkan stok reserved -> sold (PRD 8.4)
            $items = $this->db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
            foreach ($items as $item) {
                $this->db->query(
                    'UPDATE ticket_categories SET reserved_qty = reserved_qty - ?, sold_qty = sold_qty + ? WHERE id = ? AND reserved_qty >= ?',
                    [$item['quantity'], $item['quantity'], $item['ticket_category_id'], $item['quantity']]
                );
                if ($this->db->affectedRows() !== 1) {
                    throw new RuntimeException('Inkonsistensi stok reserved.');
                }
            }

            $issued = (new TicketService($this->db))->issueForBooking((int) $booking['id']);

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'markPaid gagal: {msg}', ['msg' => $e->getMessage()]);

            return ['http' => 500, 'status' => 'error'];
        }

        model(ActivityLogModel::class)->log('payment.paid', "Booking {$booking['booking_code']} lunas, {$issued} e-ticket terbit", (int) $booking['user_id']);

        // Kirim e-ticket via email SETELAH commit (FR-050). Gagal kirim tidak membatalkan pembayaran.
        (new MailService())->sendTickets((int) $booking['id']);

        return ['http' => 200, 'status' => 'paid'];
    }

    private function markFinal(int $paymentId, string $status): array
    {
        $this->db->table('payments')
            ->where(['id' => $paymentId, 'payment_status' => 'Pending']) // hanya dari Pending
            ->update(['payment_status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);

        return ['http' => 200, 'status' => strtolower($status)];
    }
}
