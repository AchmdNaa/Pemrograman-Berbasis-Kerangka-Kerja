# Naskah Video Demo JobConnect (± 8 menit)

Persiapan sebelum merekam:

1. `php artisan migrate:fresh --seed` agar data bersih, lalu `php artisan serve`.
2. Buka 3 jendela browser/profil terpisah (atau mode incognito) untuk **admin**, **perusahaan**, dan **pencari kerja** supaya tidak perlu login-logout berulang.
3. Siapkan satu file CV PDF kecil untuk diunggah.
4. Rekam layar 1920×1080 (OBS / Xbox Game Bar / Loom), zoom browser 100–110%.
5. Bagi bagian video sesuai pembagian tugas agar setiap anggota tampil/bicara.

| Waktu | Bagian | Yang ditampilkan | Narasi singkat |
|---|---|---|---|
| 0:00–0:40 | Pembukaan | Slide judul / beranda | Perkenalan anggota, nama aplikasi, masalah yang diselesaikan (lowongan tersebar, status lamaran tidak jelas, lowongan palsu). |
| 0:40–1:30 | Halaman publik | Beranda → cari "Data" → filter Magang/Remote → detail lowongan → profil perusahaan | Tamu bisa mencari tanpa login; hanya lowongan perusahaan terverifikasi yang tampil. |
| 1:30–2:20 | Registrasi & validasi | Daftar pencari kerja dengan data salah (HP & password lemah) → pesan validasi → daftar benar | Validasi server + klien, password di-hash bcrypt. |
| 2:20–3:30 | Pencari kerja | Lengkapi profil → unggah CV PDF → lamar lowongan (coba surat < 50 karakter dulu) → lamaran terkirim → coba lamar lagi (ditolak) → simpan lowongan | Satu kali melamar per lowongan; CV disimpan privat. |
| 3:30–5:00 | Perusahaan | Login `hr@nusantaradigital.test` → notifikasi lamaran baru → tinjau pelamar & buka CV → coba langsung "Diterima" (tidak ada di pilihan) → Direview → Wawancara + jadwal | Alur status state machine; setiap perubahan dicatat & dikirim notifikasi. |
| 5:00–5:30 | Kembali ke pelamar | Lonceng notifikasi → detail lamaran: progres, undangan wawancara, timeline | Pelamar memantau status secara transparan. |
| 5:30–6:00 | CRUD lowongan | Buat lowongan (tunjukkan validasi gaji maks < min) → edit → tutup → hapus | CRUD terhubung ke MySQL; lowongan berpelamar tidak bisa dihapus. |
| 6:00–7:20 | Admin | Dashboard grafik → verifikasi `PT Startup Baru Sejahtera` → kategori (tambah/edit/hapus) → pengguna (nonaktifkan) → moderasi lowongan → laporan + ekspor CSV + cetak | Peran admin menjaga kualitas platform. |
| 7:20–7:50 | Keamanan | Pelamar ganti ID lamaran di URL → 403; buka `/admin` sebagai pelamar → ditolak; login salah 6× → diblokir | Policy anti-IDOR, middleware role, rate limiting. |
| 7:50–8:20 | Responsif | DevTools → mode ponsel → beranda & menu sidebar | Tampilan menyesuaikan perangkat. |
| 8:20–8:40 | Penutup | README / struktur folder | Ringkasan teknologi (Laravel 13, MySQL, Bootstrap 5), 70 skenario uji lulus, terima kasih. |

Setelah selesai, simpan sebagai `05_VIDEO_DEMO/Video_Demo.mp4`. Jika ukurannya > 100 MB, unggah ke YouTube/Google Drive dan cantumkan tautannya di README dan Lampiran laporan (GitHub menolak file > 100 MB).
