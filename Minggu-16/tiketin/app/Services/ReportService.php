<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

/**
 * Query laporan (PRD 4.8). $eventIds = null artinya semua event (admin),
 * array berarti dibatasi ke event milik organizer.
 */
class ReportService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    private function scope($builder, ?array $eventIds, string $column = 'e.id')
    {
        if ($eventIds !== null) {
            $builder->whereIn($column, $eventIds ?: [0]);
        }

        return $builder;
    }

    /** Daftar acara (FR-061) */
    public function events(?array $eventIds): array
    {
        $b = $this->db->table('events e')
            ->select('e.event_name, ec.category_name, e.event_date, e.start_time, e.venue, e.status, u.name AS organizer,
                      COALESCE(SUM(tc.quota),0) AS quota, COALESCE(SUM(tc.sold_qty),0) AS sold')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->join('ticket_categories tc', 'tc.event_id = e.id', 'left')
            ->where('e.deleted_at', null)
            ->groupBy('e.id')->orderBy('e.event_date', 'DESC');

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Transaksi pembayaran (FR-063) */
    public function payments(?array $eventIds, ?string $from = null, ?string $to = null): array
    {
        $b = $this->db->table('payments p')
            ->select('p.payment_reference, b.booking_code, e.event_name, b.contact_name, p.payment_method, p.amount, p.payment_status, p.created_at, p.paid_at')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->orderBy('p.id', 'DESC');
        if ($from) {
            $b->where('p.created_at >=', $from . ' 00:00:00');
        }
        if ($to) {
            $b->where('p.created_at <=', $to . ' 23:59:59');
        }

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Acara populer = tiket terjual terbanyak (PRD 9.3 / 9.2) */
    public function popularEvents(?array $eventIds, int $limit = 5, bool $publishedOnly = false): array
    {
        $b = $this->db->table('events e')
            ->select('e.*, ec.category_name, COALESCE(SUM(tc.sold_qty),0) AS sold, MIN(tc.price) AS min_price')
            ->join('event_categories ec', 'ec.id = e.category_id')
            ->join('ticket_categories tc', 'tc.event_id = e.id', 'left')
            ->where('e.deleted_at', null)
            ->groupBy('e.id')
            ->orderBy('sold', 'DESC')->orderBy('e.event_date', 'ASC')
            ->limit($limit);
        if ($publishedOnly) {
            $b->where('e.status', 'published')->where('e.event_date >=', date('Y-m-d'));
        }

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Statistik per event untuk dashboard organizer (PRD 9.4) */
    public function eventStats(?array $eventIds): array
    {
        $b = $this->db->table('events e')
            ->select("e.id, e.event_name, e.event_date,
                (SELECT COALESCE(SUM(quota),0) FROM ticket_categories WHERE event_id = e.id) AS quota,
                (SELECT COALESCE(SUM(sold_qty),0) FROM ticket_categories WHERE event_id = e.id) AS sold,
                (SELECT COALESCE(SUM(quota - reserved_qty - sold_qty),0) FROM ticket_categories WHERE event_id = e.id) AS available,
                (SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE event_id = e.id AND status = 'Paid') AS revenue,
                (SELECT COUNT(*) FROM e_tickets t JOIN booking_items bi ON bi.id = t.booking_item_id JOIN bookings b ON b.id = bi.booking_id
                    WHERE b.event_id = e.id AND t.status <> 'Cancelled') AS participants,
                (SELECT COUNT(*) FROM e_tickets t JOIN booking_items bi ON bi.id = t.booking_item_id JOIN bookings b ON b.id = bi.booking_id
                    WHERE b.event_id = e.id AND t.status = 'Used') AS attended", false)
            ->where('e.deleted_at', null)
            ->orderBy('e.event_date', 'DESC');

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Pendapatan & tiket terjual per event (FR-062, FR-064) */
    public function salesByEvent(?array $eventIds, ?string $from = null, ?string $to = null): array
    {
        $b = $this->db->table('events e')
            ->select('e.id, e.event_name, e.event_date,
                COUNT(DISTINCT b.id) AS total_bookings,
                COALESCE(SUM(bi.quantity), 0) AS tickets_sold,
                COALESCE(SUM(bi.subtotal), 0) AS ticket_revenue')
            ->join('bookings b', "b.event_id = e.id AND b.status = 'Paid'", 'left')
            ->join('booking_items bi', 'bi.booking_id = b.id', 'left')
            ->where('e.deleted_at', null)
            ->groupBy('e.id')
            ->orderBy('e.event_date', 'DESC');
        if ($from) {
            $b->where('(b.booking_date IS NULL OR b.booking_date >= ' . $this->db->escape($from . ' 00:00:00') . ')', null, false);
        }
        if ($to) {
            $b->where('(b.booking_date IS NULL OR b.booking_date <= ' . $this->db->escape($to . ' 23:59:59') . ')', null, false);
        }

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Penjualan per kategori tiket (FR-065) */
    public function salesByCategory(?array $eventIds): array
    {
        $b = $this->db->table('ticket_categories tc')
            ->select('e.event_name, tc.ticket_name, tc.price, tc.quota, tc.reserved_qty, tc.sold_qty,
                      (tc.quota - tc.reserved_qty - tc.sold_qty) AS available, (tc.sold_qty * tc.price) AS revenue')
            ->join('events e', 'e.id = tc.event_id')
            ->where('e.deleted_at', null)
            ->orderBy('e.event_name');

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Daftar peserta + status kehadiran (FR-066, FR-067) */
    public function participants(?array $eventIds, ?int $eventId = null): array
    {
        $b = $this->db->table('e_tickets t')
            ->select('e.event_name, t.ticket_code, t.attendee_name, t.attendee_email, tc.ticket_name, b.booking_code, t.status, c.checkin_time')
            ->join('booking_items bi', 'bi.id = t.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('check_ins c', 'c.e_ticket_id = t.id', 'left')
            ->orderBy('e.event_name')->orderBy('t.attendee_name');
        if ($eventId) {
            $b->where('e.id', $eventId);
        }

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Rekap kehadiran per event */
    public function attendance(?array $eventIds): array
    {
        $b = $this->db->table('events e')
            ->select("e.event_name, COUNT(t.id) AS total_tickets, SUM(t.status = 'Used') AS checked_in")
            ->join('bookings b', 'b.event_id = e.id')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->join('e_tickets t', 't.booking_item_id = bi.id')
            ->groupBy('e.id');

        return $this->scope($b, $eventIds)->get()->getResultArray();
    }

    /** Angka ringkas untuk dashboard (FR-068) */
    public function dashboardStats(?array $eventIds): array
    {
        $events  = $this->scope($this->db->table('events e')->where('e.deleted_at', null), $eventIds)->countAllResults();
        $paid    = $this->scope($this->db->table('bookings b')->join('events e', 'e.id = b.event_id')
            ->select('COUNT(*) AS trx, COALESCE(SUM(b.total_amount),0) AS revenue')->where('b.status', 'Paid'), $eventIds)
            ->get()->getRowArray();
        $sold    = $this->scope($this->db->table('ticket_categories tc')->join('events e', 'e.id = tc.event_id')
            ->select('COALESCE(SUM(tc.sold_qty),0) AS sold, COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty),0) AS available'), $eventIds)
            ->get()->getRowArray();
        $checkin = $this->scope($this->db->table('check_ins c')->join('e_tickets t', 't.id = c.e_ticket_id')
            ->join('booking_items bi', 'bi.id = t.booking_item_id')->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id'), $eventIds)->countAllResults();

        $daily = $this->scope($this->db->table('bookings b')->join('events e', 'e.id = b.event_id')
            ->select('DATE(b.booking_date) AS d, SUM(b.total_amount) AS revenue')
            ->where('b.status', 'Paid')
            ->where('b.booking_date >=', date('Y-m-d', strtotime('-13 days')))
            ->groupBy('DATE(b.booking_date)')->orderBy('d'), $eventIds)->get()->getResultArray();

        $recent = $this->scope($this->db->table('bookings b')->join('events e', 'e.id = b.event_id')
            ->select('b.booking_code, b.contact_name, b.total_amount, b.status, b.booking_date, e.event_name')
            ->orderBy('b.id', 'DESC')->limit(8), $eventIds)->get()->getResultArray();

        return [
            'popular'   => $this->popularEvents($eventIds),
            'perEvent'  => $this->eventStats($eventIds),
            'events'    => $events,
            'trx'       => (int) $paid['trx'],
            'revenue'   => (float) $paid['revenue'],
            'sold'      => (int) $sold['sold'],
            'available' => (int) $sold['available'],
            'checkins'  => $checkin,
            'daily'     => $daily,
            'recent'    => $recent,
        ];
    }
}
