<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi bisnis TIKETIN. Nilai bisa di-override lewat .env, contoh:
 *   tiketin.adminFee = 5000
 *   tiketin.webhookSecret = rahasia-panjang
 */
class Tiketin extends BaseConfig
{
    /** Biaya admin per booking (Rupiah). PRD 11.1 contoh Rp5.000 */
    public int $adminFee = 5000;

    /** Batas waktu pembayaran (menit). PRD 17: default 15 menit */
    public int $bookingTtlMinutes = 15;

    /**
     * Secret untuk verifikasi signature webhook payment gateway (HMAC-SHA256).
     * WAJIB diganti di .env, jangan commit secret asli ke Git.
     */
    public string $webhookSecret = 'ganti-di-env';

    /** Aktifkan halaman mock payment gateway (hanya untuk development / demo) */
    public bool $enableMockGateway = true;
}
