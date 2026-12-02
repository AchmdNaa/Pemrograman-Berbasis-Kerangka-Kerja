<div align="center">

# 🎟️ TIKETIN

**Aplikasi pemesanan tiket event online berbasis CodeIgniter 4**

Latihan *Web Framework TIKETIN CodeIgniter* · Pemrograman Berbasis Kerangka Kerja (PBKK) kelas D · Teknik Informatika ITS

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2--8.5-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Tests](https://img.shields.io/badge/PHPUnit-7%20tests%20passing-success)

![Beranda TIKETIN](docs/screenshots/01-beranda.png)

</div>

## Daftar isi

1. [Tentang aplikasi](#tentang-aplikasi)
2. [Fitur sesuai PRD](#fitur-sesuai-prd)
3. [Teknologi](#teknologi)
4. [Cara menjalankan](#cara-menjalankan)
5. [Akun demo](#akun-demo)
6. [Panduan step-by-step dengan screenshot](#panduan-step-by-step-dengan-screenshot)
   - [A. Pengunjung](#a-pengunjung)
   - [B. Customer: pesan sampai dapat e-ticket](#b-customer-pesan-sampai-dapat-e-ticket)
   - [C. Ticket Officer: check-in di lokasi](#c-ticket-officer-check-in-di-lokasi)
   - [D. Admin & Organizer: portal manajemen](#d-admin--organizer-portal-manajemen)
7. [Arsitektur singkat](#arsitektur-singkat)
8. [Keamanan](#keamanan)
9. [Perintah tambahan](#perintah-tambahan)
10. [Struktur folder](#struktur-folder)

---

## Tentang aplikasi

TIKETIN adalah platform pemesanan tiket event (seminar, konser, festival, kegiatan komunitas). Customer mencari event, memilih tiket, membayar lewat payment gateway, lalu menerima **e-ticket ber-QR code**. Di lokasi acara, petugas men-scan QR untuk check-in. Satu QR hanya bisa dipakai satu kali.

Spesifikasi lengkap mengikuti dokumen **PRD Aplikasi TIKETIN CodeIgniter 4** dari soal, dan tampilan mengikuti mockup *Landing Page TIKETIN: Temukan Event Favoritmu* serta gambar *Alur Customer* di soal.

Ada 4 peran pengguna:

| Peran | Tugas utama |
|---|---|
| **Customer** | Cari event, pesan tiket, bayar, terima e-ticket QR, lihat riwayat |
| **Event Organizer** | Kelola event miliknya, kategori tiket & kuota, pantau penjualan, peserta, laporan |
| **Super Admin** | Semua fitur organizer + kelola pengguna & peran, kategori event, verifikasi pembayaran manual, refund, pengaturan sistem |
| **Ticket Officer** | Scan QR, validasi tiket, check-in, lihat riwayat kehadiran |

## Fitur sesuai PRD

| Modul | Fitur |
|---|---|
| Autentikasi | Register (otomatis role customer), login dengan throttle, logout, lupa & reset password (token sekali pakai), profil & ganti password |
| Event | CRUD event + upload poster, status draft/published/archived, soft delete, kategori event, pencarian & filter |
| Tiket | Banyak kategori tiket per event (Regular, VIP, Early Bird, gratis), kuota, maks per pesanan, periode penjualan |
| Booking | Kode booking unik, perhitungan total di server (subtotal + biaya admin − diskon), stok aman dari race condition, batas waktu bayar 15 menit lalu otomatis Expired, pembatalan |
| Pembayaran | Virtual Account, QRIS, E-Wallet, Transfer Bank lewat simulator payment gateway + webhook bertanda tangan HMAC, konfirmasi manual oleh admin, refund |
| E-Ticket | Satu e-ticket per peserta, QR token acak 64 karakter, unduh PDF, kirim ke email |
| Check-in | Scan QR lewat kamera (html5-qrcode) atau input manual, tolak tiket ganda / event lain / belum lunas, riwayat check-in |
| Dashboard & laporan | Statistik, grafik pendapatan (Chart.js), acara populer, statistik per acara, 6 jenis laporan export **PDF / Excel / CSV** |
| Pengaturan | Nama aplikasi, email support, rekening bank, biaya admin, batas waktu booking (disimpan di tabel `settings`) |

Daftar lengkap pemetaan FR-001 sampai FR-068 dan NFR ada di **[PENJELASAN.md](PENJELASAN.md)**.

## Teknologi

- **Backend:** CodeIgniter 4.7 (MVC + service layer), PHP 8.2–8.5
- **Database:** MySQL 8 / MariaDB, 13 tabel lewat migration + seeder
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, DataTables, Chart.js, html5-qrcode, font Inter. Semuanya disimpan lokal di `public/assets/vendor`, jadi tetap jalan tanpa internet.
- **Library:** endroid/qr-code (QR), dompdf (PDF), PhpSpreadsheet (Excel), codeigniter4/settings

## Cara menjalankan

> ⚠️ **PHP 8.6 belum didukung** CodeIgniter 4.7.6 (error `create_sid()` di session). Pakai PHP 8.5, misalnya `brew install php@8.5` di macOS.

```bash
# 1. Install dependency
composer install

# 2. Salin konfigurasi, lalu sesuaikan database.default.* dan GANTI tiketin.webhookSecret
cp env.example .env

# 3. Buat database kosong
mysql -u root -e "CREATE DATABASE tiketin CHARACTER SET utf8mb4"

# 4. Buat tabel + isi data demo
php spark migrate --all          # --all ikut membuat tabel `settings`
php spark db:seed TiketinSeeder

# 5. Jalankan server, lalu buka http://localhost:8080
php spark serve
```

Ekstensi PHP yang dibutuhkan: `intl`, `mbstring`, `mysqli`, `gd`, `dom`, `zip`.

## Akun demo

Semua akun memakai password **`password123`**.

| Peran | Email |
|---|---|
| Super Admin | `admin@tiketin.test` |
| Event Organizer | `organizer@tiketin.test` |
| Ticket Officer | `officer@tiketin.test` |
| Customer | `customer@tiketin.test` |

---

## Panduan step-by-step dengan screenshot

Skenario di bawah sama dengan skenario UAT di PRD bagian 12.3: customer membeli **2 tiket VIP Konser Akustik Kampus**, lalu tiketnya di-check-in oleh petugas. Semua screenshot diambil langsung dari aplikasi ini.

### A. Pengunjung

**Langkah 1. Buka beranda.** Navbar berisi Beranda, Event, Kategori, Cara Beli, dan Bantuan. Hero memuat tombol *Cari Event Sekarang* dan *Cara Beli Tiket*, plus 3 keunggulan (Cepat & Mudah, Aman & Terpercaya, E-Tiket QR).

![Beranda](docs/screenshots/01-beranda.png)

<details>
<summary>Lihat beranda lengkap (Event Populer, Event Terbaru, Cara Beli, Bantuan) dan tampilan mobile</summary>

![Beranda lengkap](docs/screenshots/01b-beranda-full.png)

<img src="docs/screenshots/01c-beranda-mobile.png" alt="Beranda mobile" width="320">

</details>

**Langkah 2. Lihat daftar event.** Event bisa dicari berdasarkan nama/lokasi dan difilter per kategori. Hanya event *published* yang tanggalnya belum lewat yang tampil.

![Daftar event](docs/screenshots/02-daftar-event.png)

**Langkah 3. Daftar akun.** Akun baru otomatis berperan *customer*. Role tidak bisa dipilih dari form, supaya orang tidak bisa mendaftar sebagai admin.

![Register](docs/screenshots/03-register.png)

**Langkah 4. Login.** Ada link *Lupa password*. Login dibatasi (throttle) untuk mencegah brute force.

![Login](docs/screenshots/04-login.png)

### B. Customer: pesan sampai dapat e-ticket

**Langkah 5. Dashboard customer.** Login sebagai `customer@tiketin.test`. Isinya ringkasan pesanan dan tiket aktif.

![Dashboard customer](docs/screenshots/05-dashboard-customer.png)

**Langkah 6. Pilih tiket.** Buka *Konser Akustik Kampus*, isi jumlah VIP = 2, lengkapi data pemesan, lalu klik **Pesan Sekarang**. Harga final selalu dihitung ulang di server, jadi harga yang dikirim browser tidak dipercaya.

![Pilih tiket](docs/screenshots/06-detail-event-pilih-tiket.png)

**Langkah 7. Booking dibuat dengan status Pending.** Totalnya **Rp505.000** (2 × Rp250.000 + biaya admin Rp5.000), sama dengan contoh PRD 11.1. Stok tiket langsung di-*reserve* selama 15 menit. Pilih metode pembayaran lalu klik **Bayar**.

![Booking pending](docs/screenshots/07-detail-booking-pending.png)

**Langkah 8. Payment gateway simulator.** Halaman ini menggantikan halaman Midtrans/Xendit. Tombolnya mengirim notifikasi **webhook bertanda tangan HMAC-SHA256** ke `/webhooks/payment`, persis alur payment gateway sungguhan. Klik **Simulasikan BERHASIL**.

![Payment gateway simulator](docs/screenshots/08-payment-gateway-simulator.png)

**Langkah 9. Pembayaran berhasil.** Status booking berubah menjadi **Paid**, e-ticket terbit, dan bukti transaksi PDF bisa diunduh.

![Booking paid](docs/screenshots/09-booking-paid.png)

**Langkah 10. Tiket Saya.** Satu e-ticket dibuat untuk setiap peserta, jadi 2 tiket VIP menghasilkan 2 e-ticket.

![Tiket saya](docs/screenshots/10-tiket-saya.png)

**Langkah 11. E-ticket dengan QR code.** QR berisi token acak 64 karakter (`random_bytes`) yang tidak bisa ditebak. E-ticket bisa diunduh sebagai PDF atau dikirim ke email.

![E-ticket QR](docs/screenshots/11-eticket-qr.png)

**Langkah 12. Riwayat booking.**

![Riwayat booking](docs/screenshots/12-riwayat-booking.png)

**Langkah 13. Hak akses dijaga.** Kalau customer mencoba membuka `/admin/dashboard`, aplikasi menolak dengan **403**.

![403](docs/screenshots/13-akses-ditolak-403.png)

### C. Ticket Officer: check-in di lokasi

**Langkah 14. Halaman check-in.** Login sebagai `officer@tiketin.test` lalu pilih event yang ditugaskan. QR bisa di-scan lewat kamera HP/laptop, atau token di-input manual.

![Check-in](docs/screenshots/14-checkin-officer.png)

**Langkah 15. Scan pertama: check-in berhasil.** Status tiket berubah dari *Valid* menjadi *Used*, dan tercatat di riwayat check-in.

![Check-in berhasil](docs/screenshots/15-checkin-berhasil.png)

**Langkah 16. Scan kedua: ditolak.** Tiket yang sama tidak bisa dipakai dua kali. Update status dilakukan secara atomik (`UPDATE ... WHERE status = 'Valid'`), jadi dua scan bersamaan pun hanya satu yang lolos.

![Check-in ditolak](docs/screenshots/16-checkin-ditolak-sudah-dipakai.png)

Tiket juga ditolak kalau di-scan di event lain:

![Check-in event lain](docs/screenshots/16b-checkin-ditolak-event-lain.png)

### D. Admin & Organizer: portal manajemen

Login sebagai `admin@tiketin.test` (atau `organizer@tiketin.test`, yang hanya melihat event miliknya sendiri).

**Langkah 17. Dashboard.** Kartu statistik, grafik pendapatan 14 hari, transaksi terbaru, acara populer, dan statistik per acara (kuota, terjual, tersedia, pendapatan, peserta, hadir).

![Dashboard admin](docs/screenshots/17-dashboard-admin.png)

**Langkah 18. Kelola event.**

![Kelola event](docs/screenshots/18-kelola-event.png)

**Langkah 19. Kelola kategori tiket & petugas.** Atur harga, kuota, maks per pesanan, periode jual, dan officer yang ditugaskan di event.

![Kelola tiket dan petugas](docs/screenshots/19-kelola-tiket-petugas.png)

**Langkah 20. Tambah event + upload poster.** Poster divalidasi (hanya JPG/PNG/WEBP maks 2 MB) dan disimpan dengan nama acak.

![Tambah event](docs/screenshots/20-tambah-event.png)

**Langkah 21. Kategori event** (khusus admin).

![Kategori event](docs/screenshots/21-kategori-event.png)

**Langkah 22. Data booking.** Filter per status dan tombol refund untuk booking yang sudah lunas.

![Data booking](docs/screenshots/22-data-booking.png)

**Langkah 23. Data pembayaran.** Pembayaran metode *Konfirmasi Manual* diverifikasi di sini (Terima/Tolak).

![Data pembayaran](docs/screenshots/23-data-pembayaran.png)

**Langkah 24. Data e-ticket.**

![Data e-ticket](docs/screenshots/24-data-eticket.png)

**Langkah 25. Laporan.** Ada 6 jenis laporan (daftar acara, penjualan & pendapatan, transaksi pembayaran, per kategori, peserta, kehadiran), masing-masing bisa di-export ke **PDF, Excel, dan CSV**.

![Laporan](docs/screenshots/25-laporan.png)

**Langkah 26. Kelola pengguna** (khusus admin).

![Kelola pengguna](docs/screenshots/26-kelola-pengguna.png)

**Langkah 27. Pengaturan sistem** (khusus admin).

![Pengaturan](docs/screenshots/27-pengaturan.png)

---

## Arsitektur singkat

```
Browser ──> Routes ──> Filters (CSRF, auth, role) ──> Controller ──> Service ──> Model ──> MySQL
                                                            │
                                                            └──> View (Bootstrap 5)
Payment gateway ──> POST /webhooks/payment (HMAC) ──> PaymentService ──> TicketService (e-ticket + QR)
```

- **Controller tipis, logika di Service.** `BookingService`, `PaymentService`, `TicketService`, `ReportService`, dan lainnya, supaya logika bisnis bisa di-unit test dan dipakai ulang.
- **Stok aman dari race condition.** Reservasi memakai `UPDATE ... WHERE quota >= reserved_qty + sold_qty + ?` di dalam transaksi DB, jadi tiket tidak bisa *oversold* walaupun banyak orang membeli bersamaan.
- **Webhook idempotent.** `gateway_event_id` unik, sehingga notifikasi yang dikirim ulang tidak membuat e-ticket dobel.

Penjelasan desain lengkap ada di [PENJELASAN.md](PENJELASAN.md).

## Keamanan

| Ancaman | Pencegahan |
|---|---|
| CSRF | Filter CSRF global (kecuali webhook, yang memakai HMAC) |
| SQL Injection | Query Builder / parameter binding |
| XSS | `esc()` di semua view, hasil scan ditampilkan pakai `textContent` |
| IDOR | Data customer selalu difilter `user_id`, organizer hanya melihat event miliknya |
| Mass assignment | `$allowedFields` di model, role saat register di-hardcode |
| Brute force | Throttle login & lupa password |
| Upload berbahaya | Whitelist MIME, ekstensi dari MIME (bukan dari nama file), nama acak, `.htaccess` tanpa eksekusi script |
| Pemalsuan webhook | Tanda tangan HMAC-SHA256 dicek dengan `hash_equals` |
| CSV/Excel injection | Sel yang diawali `= + - @` di-escape |
| Secret | `.env` tidak di-commit, gunakan `env.example` |

## Perintah tambahan

```bash
# Expire booking yang lewat batas bayar (bisa dijadwalkan cron tiap menit)
php spark bookings:expire

# Unit test
vendor/bin/phpunit --no-coverage

# Uji webhook manual
BODY='{"event_id":"evt_001","reference":"PAY-XXXX","status":"paid","amount":505000}'
SIG=$(printf '%s' "$BODY" | openssl dgst -sha256 -hmac 'ISI_webhookSecret_DI_.env' | awk '{print $2}')
curl -X POST http://localhost:8080/webhooks/payment -H "X-Signature: $SIG" -d "$BODY"
```

Halaman riwayat/detail booking juga menjalankan expire secara *lazy*, jadi demo tetap jalan walaupun cron belum dipasang.

## Struktur folder

```
app/
├── Config/            # Routes.php, Filters.php, Tiketin.php
├── Controllers/       # publik, auth, customer, officer
│   └── Admin/         # portal manajemen (admin & organizer)
├── Services/          # Booking, Payment, Ticket, QRCode, Report, Pdf, Mail
├── Filters/           # AuthFilter, RoleFilter (RBAC)
├── Models/            # 13 model untuk 13 tabel
├── Commands/          # bookings:expire
├── Database/          # Migrations (13 tabel + FK + index), Seeds
├── Helpers/           # rupiah(), status_badge(), tgl_id(), ...
└── Views/             # layouts, home, events, bookings, tickets, admin, officer
public/assets/         # CSS tema + vendor lokal
docs/screenshots/      # screenshot di README ini
tests/unit/            # BookingServiceTest, SecurityLogicTest
```
