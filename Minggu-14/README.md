# Tugas Pemrograman Berbasis Kerangka Kerja (PBKK) — Minggu 14

**Nama:** Achmad Najwa
**NIM:** 5025231265
**Kelas:** PBKK D
**Materi:** Latihan Web Framework — Aplikasi Pemesanan Tiket Online (**TIKETIN**) dengan CodeIgniter 4

Soal: [Latihan Web Framework Ticketin Code Igniter](https://fajarbaskoro.blogspot.com/2026/12/latihan-framework-ticketin-code-igniter.html) dan PRD TIKETIN yang ditautkan di halaman tersebut.

---

## Ringkasan

Implementasi MVP dari PRD TIKETIN dengan CodeIgniter 4.7, MySQL, dan Bootstrap 5:

- 13 tabel sesuai PRD (migration + seeder), dengan RBAC untuk 4 role (Admin, Organizer, Ticket Officer, Customer)
- Event & ticket management: CRUD, upload poster, kuota, periode penjualan
- Booking dengan reservasi stok atomik (anti-overselling) dan auto-expire setelah 15 menit
- Payment: simulator gateway + webhook dengan signature HMAC dan idempotency
- E-ticket dengan QR token acak + PDF (Dompdf)
- Check-in QR (scan kamera / input manual) yang menolak tiket yang sudah dipakai
- Laporan penjualan, kategori, peserta, dan kehadiran (PDF/CSV) + dashboard Chart.js

## Dokumen

- Cara menjalankan dan akun demo: [tiketin/README.md](tiketin/README.md)
- Penjelasan desain, keamanan, dan hasil pengujian: [tiketin/PENJELASAN.md](tiketin/PENJELASAN.md)
