# Panduan Presentasi & Demo (± 10–15 menit)

## Susunan slide (10–12 slide)

1. **Judul** — JobConnect, nama & NIM anggota, kelas, dosen.
2. **Latar belakang & masalah** — rekrutmen tersebar, status lamaran tidak jelas, risiko lowongan palsu.
3. **Solusi & tujuan** — platform terpusat dengan perusahaan terverifikasi dan status lamaran transparan.
4. **Aktor & fitur utama** — Tamu, Pencari Kerja, Perusahaan, Admin (gunakan Use Case Diagram).
5. **Alur utama** — Activity Diagram melamar → keputusan.
6. **ERD** — 9 tabel, relasi penting (users–companies 1:1, vacancies–applications 1:N, saved_jobs M:N, histories sebagai audit trail).
7. **Arsitektur Laravel** — Route → Middleware → Controller → Form Request/Policy → Service → Eloquent → Blade.
8. **Keamanan** — rate limit, bcrypt, CSRF, policy anti-IDOR, upload aman, CSV injection.
9. **Pengujian** — 70 skenario black-box, 100% lulus (SQLite & MySQL).
10. **Demo langsung** (lihat naskah video, versi singkat 5 menit).
11. **Kesimpulan & saran**.
12. **Terima kasih / tanya jawab**.

## Pembagian bicara (sesuaikan)

| Anggota | Bagian |
|---|---|
| Achmad Najwa | Slide 6–8 (database, arsitektur, keamanan) + demo perusahaan & admin |
| Anggota 2 | Slide 1–5 (latar belakang, fitur, UI) + demo publik & pencari kerja |
| Anggota 3 | Slide 9–12 (pengujian, kesimpulan) + demo keamanan & responsif |

## Pertanyaan yang mungkin diajukan

| Pertanyaan | Inti jawaban |
|---|---|
| Kenapa memakai Laravel? | MVC, Eloquent ORM, migration, validasi, auth, policy, proteksi CSRF/XSS bawaan → cepat dan aman. |
| Bagaimana mencegah pelamar melamar dua kali? | Cek di service + unique index `(job_vacancy_id, user_id)` di database, di dalam transaksi dengan `lockForUpdate`. |
| Bagaimana memastikan perusahaan tidak membuka lamaran perusahaan lain? | `ApplicationPolicy` memeriksa `vacancy.company_id == user.company.id`; percobaan ganti ID → 403. |
| Kenapa CV tidak disimpan di folder public? | Agar tidak bisa diunduh lewat URL langsung; file dikirim lewat controller setelah lolos policy. |
| Apa fungsi tabel riwayat status? | Audit trail: siapa mengubah status, kapan, dan catatannya; ditampilkan sebagai timeline. |
| Kenapa memakai DB transaction? | Lamaran, riwayat, dan notifikasi harus tersimpan bersama; jika satu gagal semuanya dibatalkan. |
| Bagaimana jika perusahaan belum diverifikasi? | Lowongan hanya bisa disimpan sebagai draf dan tidak tampil ke publik sampai admin memverifikasi. |
| Bagaimana pengujiannya? | Skrip black-box Python yang meniru pengguna (ambil CSRF, kirim form, unggah file) — 70 skenario. |

## Checklist sebelum hari H

- [ ] `php artisan migrate:fresh --seed` berhasil di laptop yang dipakai presentasi
- [ ] Akun demo bisa login
- [ ] File CV PDF untuk demo tersedia
- [ ] Video demo dan laporan PDF sudah diunggah
- [ ] Nama & NIM semua anggota sudah diisi di README dan laporan
