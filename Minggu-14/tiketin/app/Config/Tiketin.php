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
    /**
     * Nilai default. Admin bisa mengubah appName, supportEmail, adminFee, bookingTtlMinutes,
     * dan bankAccount lewat menu Pengaturan; nilainya disimpan di tabel `settings`
     * (library resmi codeigniter4/settings) dan dibaca dengan setting('Tiketin.adminFee').
     */
    public string $appName = 'TIKETIN';

    public string $supportEmail = 'support@tiketin.test';

    /** Rekening tujuan untuk metode "Konfirmasi Manual" */
    public string $bankAccount = 'BCA 1234567890 a.n. TIKETIN';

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
