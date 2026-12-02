<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use CodeIgniter\Database\BaseConnection;
use Config\Tiketin;
use RuntimeException;

/**
 * Logika bisnis booking + manajemen stok (PRD 4.4, 8.4, 11.1, 11.2).
 *
 * Kenapa di Service, bukan di Controller?
 *  - Controller cukup urus request/response. Logika booking dipakai juga oleh
 *    command `bookings:expire` (CLI) -> kalau ditaruh di controller, nggak bisa dipakai ulang.
 *  - Gampang di-unit-test.
 */
class BookingService
{
    private BaseConnection $db;
    private Tiketin $config;

    public function __construct(?BaseConnection $db = null, ?Tiketin $config = null)
    {
        $this->db     = $db ?? db_connect();
        $this->config = $config ?? config(Tiketin::class);
    }

    /**
     * Total = (Harga x Quantity) + Admin Fee - Discount   (PRD 11.1)
     * Pure function -> gampang dites. Pakai integer rupiah supaya nggak kena masalah float.
     *
     * @param list<array{price: int|float|string, quantity: int}> $items
     */
    public static function calculateTotal(array $items, int $adminFee, int $discount = 0): array
    {
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (int) round((float) $item['price']) * (int) $item['quantity'];
        }
        $total = max(0, $subtotal + $adminFee - $discount);

        return ['subtotal' => $subtotal, 'admin_fee' => $adminFee, 'discount' => $discount, 'total' => $total];
    }

    /**
     * Membuat booking + reservasi stok secara ATOMIK.
     *
     * @param array<int|string, int|string> $quantities  [ticket_category_id => qty]
     * @param array{name: string, email: string, phone?: string} $contact
     *
     * @throws RuntimeException kalau stok habis / input tidak valid (pesan aman ditampilkan ke user)
     */
    public function create(int $userId, int $eventId, array $quantities, array $contact): array
    {
        // 1) Buang qty 0 / negatif, paksa jadi integer
        $quantities = array_filter(array_map('intval', $quantities), static fn ($q) => $q > 0);
        if ($quantities === []) {
            throw new RuntimeException('Pilih minimal 1 tiket.');
        }

        $event = $this->db->table('events')
            ->where(['id' => $eventId, 'status' => 'published', 'deleted_at' => null])
            ->get()->getRowArray();
        if (! $event || $event['event_date'] < date('Y-m-d')) {
            throw new RuntimeException('Event tidak tersedia.');
        }

        // 2) Ambil kategori tiket. HARGA DIAMBIL DARI DATABASE, bukan dari form
        //    (kalau dari form, user bisa ubah harga lewat DevTools -> price tampering).
        $categories = $this->db->table('ticket_categories')
            ->whereIn('id', array_keys($quantities))
            ->where('event_id', $eventId) // cegah pesan kategori milik event lain
            ->get()->getResultArray();

        if (count($categories) !== count($quantities)) {
            throw new RuntimeException('Kategori tiket tidak valid.');
        }

        $now   = date('Y-m-d H:i:s');
        $items = [];
        foreach ($categories as $cat) {
            $qty = $quantities[$cat['id']];
            if ($cat['status'] !== 'active') {
                throw new RuntimeException("Tiket {$cat['ticket_name']} sedang tidak dijual.");
            }
            if (($cat['sale_start'] && $now < $cat['sale_start']) || ($cat['sale_end'] && $now > $cat['sale_end'])) {
                throw new RuntimeException("Tiket {$cat['ticket_name']} di luar periode penjualan.");
            }
            if ($qty > (int) $cat['max_per_order']) {
                throw new RuntimeException("Maksimal {$cat['max_per_order']} tiket {$cat['ticket_name']} per pesanan.");
            }
            $items[] = ['category' => $cat, 'price' => $cat['price'], 'quantity' => $qty];
        }

        $calc = self::calculateTotal($items, $this->config->adminFee);

        // 3) Transaksi database: reservasi stok + insert booking harus sukses semua atau batal semua
        $this->db->transBegin();

        try {
            foreach ($items as $item) {
                // UPDATE BERSYARAT = kunci anti-overselling.
                // Cek stok dan tambah reserved terjadi dalam SATU statement, jadi MySQL
                // mengunci baris itu. Kalau 2 user rebutan tiket terakhir, yang kedua
                // dapat affectedRows = 0 -> gagal, bukan stok minus.
                // (Ditulis "quota >= reserved + sold + ?" bukan "quota - reserved - sold >= ?"
                //  karena kolomnya UNSIGNED; pengurangan bisa error out-of-range.)
                // Tanda ? = parameter binding -> nilai di-escape, aman dari SQL injection.
                $this->db->query(
                    "UPDATE ticket_categories
                        SET reserved_qty = reserved_qty + ?
                      WHERE id = ? AND status = 'active'
                        AND quota >= reserved_qty + sold_qty + ?",
                    [$item['quantity'], $item['category']['id'], $item['quantity']]
                );

                if ($this->db->affectedRows() !== 1) {
                    throw new RuntimeException("Maaf, stok tiket {$item['category']['ticket_name']} tidak mencukupi.");
                }
            }

            $code = $this->generateBookingCode();
            $this->db->table('bookings')->insert([
                'booking_code'  => $code,
                'user_id'       => $userId,
                'event_id'      => $eventId,
                'booking_date'  => $now,
                'contact_name'  => $contact['name'],
                'contact_email' => $contact['email'],
                'contact_phone' => $contact['phone'] ?? null,
                'subtotal'      => $calc['subtotal'],
                'admin_fee'     => $calc['admin_fee'],
                'discount'      => $calc['discount'],
                'total_amount'  => $calc['total'],
                'status'        => 'Pending',
                'expired_at'    => date('Y-m-d H:i:s', strtotime("+{$this->config->bookingTtlMinutes} minutes")),
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $bookingId = (int) $this->db->insertID();

            foreach ($items as $item) {
                $this->db->table('booking_items')->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $item['category']['id'],
                    'quantity'           => $item['quantity'],
                    'unit_price'         => $item['price'],                 // snapshot harga
                    'subtotal'           => $item['price'] * $item['quantity'],
                ]);
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }

        model(ActivityLogModel::class)->log('booking.create', "Booking {$code}", $userId);

        return ['id' => $bookingId, 'booking_code' => $code];
    }

    /** Booking Pending -> Cancelled oleh customer, stok dikembalikan. */
    public function cancel(int $bookingId, int $userId): bool
    {
        return $this->release($bookingId, 'Cancelled', $userId);
    }

    /**
     * Expire semua booking Pending yang lewat batas bayar (FR-034).
     * Dipanggil oleh command `php spark bookings:expire` (cron tiap menit),
     * dan juga "lazy" saat user membuka halaman booking.
     */
    public function expireOverdue(): int
    {
        $ids = $this->db->table('bookings')
            ->select('id')
            ->where('status', 'Pending')
            ->where('expired_at <', date('Y-m-d H:i:s'))
            ->get()->getResultArray();

        $count = 0;
        foreach ($ids as $row) {
            if ($this->release((int) $row['id'], 'Expired')) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Ubah booking Pending ke status akhir (Expired/Cancelled) & lepas stok reserved.
     * SELECT ... FOR UPDATE mengunci baris booking supaya tidak bentrok dengan
     * webhook pembayaran yang datang bersamaan.
     */
    private function release(int $bookingId, string $newStatus, ?int $userId = null): bool
    {
        $this->db->transBegin();

        try {
            $sql    = "SELECT * FROM bookings WHERE id = ? AND status = 'Pending'" . ($userId ? ' AND user_id = ?' : '') . ' FOR UPDATE';
            $params = $userId ? [$bookingId, $userId] : [$bookingId];
            $booking = $this->db->query($sql, $params)->getRowArray();

            if (! $booking) {
                $this->db->transRollback();

                return false;
            }

            $items = $this->db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();
            foreach ($items as $item) {
                $this->db->query(
                    'UPDATE ticket_categories SET reserved_qty = reserved_qty - ? WHERE id = ? AND reserved_qty >= ?',
                    [$item['quantity'], $item['ticket_category_id'], $item['quantity']]
                );
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('bookings')->where('id', $bookingId)->update(['status' => $newStatus, 'updated_at' => $now]);
            $this->db->table('payments')->where(['booking_id' => $bookingId, 'payment_status' => 'Pending'])
                ->update(['payment_status' => 'Expired', 'updated_at' => $now]);

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }

        return true;
    }

    private function generateBookingCode(): string
    {
        // random_bytes = CSPRNG, kode tidak bisa ditebak berurutan
        return 'TKT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
