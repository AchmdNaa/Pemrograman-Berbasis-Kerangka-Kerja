# TIKETIN – Online Ticket Booking (CodeIgniter 4)

Implementasi MVP dari PRD TIKETIN (latihan Pemrograman Berbasis Kerangka Kerja).
Stack: CodeIgniter 4.7, PHP 8.2–8.5, MySQL 8 / MariaDB, Bootstrap 5, DataTables, Chart.js, Dompdf, PhpSpreadsheet, endroid/qr-code, codeigniter4/settings.

> **Catatan PHP 8.6:** CodeIgniter 4.7.6 belum kompatibel (muncul error `create_sid()` di session handler). Pakai PHP 8.5, misalnya `brew install php@8.5`.

Penjelasan desain dan keamanan ada di **[PENJELASAN.md](PENJELASAN.md)**.

## Cara menjalankan (lokal, mis. XAMPP/Laragon)

```bash
# 1. Install dependency (folder vendor/ tidak ikut di zip)
composer install

# 2. Konfigurasi
cp env.example .env
#   lalu sesuaikan database.default.* dan GANTI tiketin.webhookSecret

# 3. Buat database kosong
mysql -u root -e "CREATE DATABASE tiketin CHARACTER SET utf8mb4"

# 4. Migration + data demo
php spark migrate --all          # --all: ikut membuat tabel `settings` dari library codeigniter4/settings
php spark db:seed TiketinSeeder

# 5. Jalankan
php spark serve
# buka http://localhost:8080
```

Ekstensi PHP yang dibutuhkan: `intl`, `mbstring`, `mysqli`, `gd` (untuk QR), `dom` (untuk Dompdf), `zip` (untuk Excel).

Semua aset frontend (Bootstrap, Bootstrap Icons, DataTables, Chart.js, html5-qrcode, font Inter) disimpan lokal di `public/assets/vendor`, jadi aplikasi tetap jalan tanpa internet/CDN.

### Akun demo (password: `password123`)

| Role | Email |
|---|---|
| Super Admin | admin@tiketin.test |
| Event Organizer | organizer@tiketin.test |
| Ticket Officer | officer@tiketin.test |
| Customer | customer@tiketin.test |

### Skenario demo (sesuai UAT PRD 12.3)

1. Login sebagai **customer**, buka event "Konser Akustik Kampus", pesan 2 tiket VIP. Totalnya Rp505.000, sama dengan contoh PRD 11.1.
2. Di halaman booking pilih metode lalu klik **Bayar**. Kamu akan masuk ke *Payment Gateway Simulator*. Klik **Simulasikan BERHASIL**.
3. Booking jadi **Paid**, e-ticket + QR terbit di **Tiket Saya**, dan bisa diunduh sebagai PDF.
4. Login sebagai **officer**, buka **Check-in**, lalu scan QR pakai kamera (atau tempel token manual). Scan kedua akan **ditolak** ("sudah digunakan").
5. Login sebagai **admin/organizer** untuk melihat dashboard, laporan, dan export PDF/Excel.
6. Coba juga: metode **Konfirmasi Manual** (diverifikasi admin di menu Transaksi → Pembayaran), **Refund** di menu Booking, **Lupa password** di halaman login (di mode development link reset ditampilkan di layar kalau SMTP belum diatur), halaman **Profil**, **Kategori Event**, **Data E-Ticket**, dan **Pengaturan**.

### Expire booking otomatis

```bash
php spark bookings:expire          # manual
# cron tiap menit (Linux):
* * * * * cd /path/ke/tiketin && php spark bookings:expire >> /dev/null 2>&1
```

Halaman riwayat/detail booking juga menjalankan expire secara "lazy", jadi demo tetap jalan walaupun cron belum dipasang.

### Uji webhook manual (pengganti sandbox payment gateway)

```bash
BODY='{"event_id":"evt_001","reference":"PAY-XXXX","status":"paid","amount":505000}'
SIG=$(printf '%s' "$BODY" | openssl dgst -sha256 -hmac 'ISI_webhookSecret_DI_.env' | awk '{print $2}')
curl -X POST http://localhost:8080/webhooks/payment -H "X-Signature: $SIG" -d "$BODY"
```

### Unit test

```bash
vendor/bin/phpunit --no-coverage
```

## Struktur penting

```
app/
├── Config/Routes.php, Filters.php, Tiketin.php
├── Controllers/            # public + customer + officer
│   └── Admin/              # management portal (admin & organizer)
├── Services/               # BookingService, PaymentService, TicketService, QRCodeService, ReportService
├── Filters/                # AuthFilter, RoleFilter (RBAC)
├── Models/                 # 13 model sesuai 13 tabel
├── Commands/ExpireBookings.php
├── Database/Migrations/    # 13 tabel + FK + index
├── Database/Seeds/TiketinSeeder.php
├── Helpers/tiketin_helper.php
└── Views/
public/uploads/             # poster (.htaccess: no script execution)
tests/unit/BookingServiceTest.php
```
