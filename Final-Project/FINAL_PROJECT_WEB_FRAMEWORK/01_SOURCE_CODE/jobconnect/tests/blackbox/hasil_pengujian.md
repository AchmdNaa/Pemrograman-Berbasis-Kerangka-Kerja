| No | ID | Modul | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|---|---|
| 1 | AUTH-01 | Autentikasi | Tamu membuka dashboard pencari kerja | Diarahkan ke halaman login | ✅ Berhasil |
| 2 | AUTH-02 | Autentikasi | Login dengan password salah (US1) | Muncul pesan 'Email atau password salah' | ✅ Berhasil |
| 3 | AUTH-03 | Validasi | Login dengan format email salah & password kosong | Pesan validasi berbahasa Indonesia | ✅ Berhasil |
| 4 | AUTH-04 | Keamanan | 6x login gagal berturut-turut (brute force) | Login diblokir sementara (rate limit) | ✅ Berhasil |
| 5 | AUTH-05 | Keamanan | POST login tanpa token CSRF | Ditolak dengan HTTP 419 | ✅ Berhasil |
| 6 | AUTH-06 | Validasi | Registrasi: HP salah, password < 8 karakter & beda konfirmasi, S&K tidak dicentang (US1) | Pesan validasi per field | ✅ Berhasil |
| 7 | AUTH-07 | Validasi | Registrasi dengan email yang sudah terdaftar (US1: email unik) | Pesan 'Email sudah terdaftar' | ✅ Berhasil |
| 8 | AUTH-08 | Registrasi | Registrasi pencari kerja dengan data valid | Akun dibuat, otomatis login, ke halaman Profil & Skill | ✅ Berhasil |
| 9 | AUTH-09 | Validasi | Registrasi perusahaan tanpa nama, industri, kota | Pesan wajib diisi untuk data perusahaan | ✅ Berhasil |
| 10 | AUTH-10 | Registrasi | Registrasi perusahaan dengan data valid | Akun dibuat, status menunggu verifikasi | ✅ Berhasil |
| 11 | AUTH-11 | Keamanan | Registrasi dengan role=admin (manipulasi form) | Ditolak validasi | ✅ Berhasil |
| 12 | AUTH-12 | Reset Password | Minta tautan reset password (A1) | Pesan terkirim + tautan reset (mode pengembangan) | ✅ Berhasil |
| 13 | AUTH-13 | Reset Password | Simpan password baru lewat tautan reset | Password berubah, bisa login dengan password baru | ✅ Berhasil |
| 14 | AUTH-14 | Keamanan | Memakai ulang tautan reset yang sudah dipakai | Ditolak: tautan tidak valid | ✅ Berhasil |
| 15 | ROLE-01 | Hak Akses | Pencari kerja membuka /admin/dashboard | Ditolak, kembali ke dashboard sendiri + pesan | ✅ Berhasil |
| 16 | ROLE-02 | Hak Akses | Perusahaan membuka menu pencari kerja | Ditolak, kembali ke dashboard perusahaan | ✅ Berhasil |
| 17 | ROLE-03 | Hak Akses | Pencari kerja membuka data master admin | Ditolak | ✅ Berhasil |
| 18 | ROLE-04 | Keamanan (IDOR) | Pencari kerja membuka lamaran orang lain dengan mengganti ID di URL | HTTP 403 | ✅ Berhasil |
| 19 | ROLE-05 | Keamanan (IDOR) | Pencari kerja mengunduh CV pelamar lain | HTTP 403 | ✅ Berhasil |
| 20 | ROLE-06 | Hak Akses | Pencari kerja mengunduh CV lamarannya sendiri | HTTP 200, file PDF | ✅ Berhasil |
| 21 | ROLE-07 | Keamanan (IDOR) | Perusahaan membuka lamaran untuk lowongan perusahaan lain | HTTP 403 | ✅ Berhasil |
| 22 | ROLE-08 | Keamanan (IDOR) | Perusahaan membuka form edit lowongan perusahaan lain | HTTP 403 | ✅ Berhasil |
| 23 | ROLE-10 | Keamanan (IDOR) | Perusahaan membuka rekomendasi kandidat untuk lowongan perusahaan lain | HTTP 403 | ✅ Berhasil |
| 24 | ROLE-09 | Keamanan | Mengakses file CV langsung lewat URL /storage | Tidak ditemukan (CV di disk privat) | ✅ Berhasil |
| 25 | PUB-01 | Pencarian | Cari lowongan dengan kata kunci 'Kotlin' | Lowongan Mobile Developer tampil, lowongan Data tidak | ✅ Berhasil |
| 26 | PUB-02 | Pencarian | Filter kota = Surabaya | Semua hasil berlokasi di Surabaya | ✅ Berhasil |
| 27 | PUB-03 | Pencarian | Filter tipe kerja = Magang | Semua hasil bertipe Magang | ✅ Berhasil |
| 28 | PUB-04 | Pencarian | Filter gaji minimal Rp15.000.000 | Gaji maksimal semua hasil ≥ Rp15.000.000 | ✅ Berhasil |
| 29 | PUB-05 | Pencarian | Filter kategori pekerjaan + sistem kerja | Halaman tampil tanpa error | ✅ Berhasil |
| 30 | PUB-06 | Keamanan (SQLi) | Pencarian dengan payload ' OR 1=1 -- | Tidak error, 0 hasil | ✅ Berhasil |
| 31 | PUB-07 | Validasi | Parameter kota yang tidak ada (city=99999) | Ditolak validasi, tidak error 500 | ✅ Berhasil |
| 32 | PUB-08 | Hak Akses | Halaman perusahaan belum terverifikasi dibuka publik | HTTP 404 | ✅ Berhasil |
| 33 | SEEK-01 | Lamaran | Pencari kerja baru (profil kosong) mencoba melamar | Diarahkan ke profil + pesan 'Lengkapi profil' | ✅ Berhasil |
| 34 | SEEK-02 | Validasi | Simpan profil tanpa judul profil dan IPK 4,50 | Pesan judul wajib diisi & IPK antara 0–4 | ✅ Berhasil |
| 35 | SEEK-03 | Keamanan (Upload) | Unggah file PHP yang dinamai cv.pdf | Ditolak (isi file bukan PDF) | ✅ Berhasil |
| 36 | SEEK-04 | Profil | Simpan profil lengkap (kota, pendidikan, IPK, gaji) + CV PDF (A6) | Profil tersimpan, CV tampil | ✅ Berhasil |
| 37 | SEEK-05 | Validasi | Simpan skill dengan level 6 dan skill ganda (US2) | Pesan level 1–5 & skill dipilih lebih dari sekali | ✅ Berhasil |
| 38 | SEEK-06 | Validasi | Simpan skill yang tidak ada di data master (US2) | Ditolak: skill tidak valid | ✅ Berhasil |
| 39 | SEEK-07 | Profil | Simpan 5 skill dari daftar master beserta level (US2) | 5 skill tersimpan | ✅ Berhasil |
| 40 | SEEK-08 | Validasi | Kirim lamaran dengan surat lamaran < 50 karakter | Pesan minimal 50 karakter | ✅ Berhasil |
| 41 | SEEK-09 | Lamaran | Kirim lamaran valid memakai CV profil (A8) | Lamaran tersimpan, status Dikirim + kode | ✅ Berhasil |
| 42 | SEEK-10 | Lamaran | Melamar lowongan yang sama dua kali (US5) | Ditolak: 'Anda sudah melamar' | ✅ Berhasil |
| 43 | SEEK-11 | Dashboard | Status lamaran terbaru tampil di dashboard (US5, A9) | Lamaran baru tampil berstatus Dikirim | ✅ Berhasil |
| 44 | SEEK-12 | Lamaran | Melamar lowongan yang sudah ditutup | Ditolak: 'tidak menerima lamaran' | ✅ Berhasil |
| 45 | SEEK-13 | Simpan Lowongan | Simpan lowongan ke daftar | Lowongan muncul di menu Tersimpan | ✅ Berhasil |
| 46 | SEEK-14 | Simpan Lowongan | Klik simpan sekali lagi (toggle) | Lowongan dihapus dari daftar | ✅ Berhasil |
| 47 | COMP-01 | Notifikasi | Perusahaan menerima notifikasi lamaran baru | Notifikasi 'Lamaran baru masuk' tampil | ✅ Berhasil |
| 48 | COMP-02 | Status Lamaran | Ubah status Dikirim → Diterima (melompati tahap) | Ditolak: tidak diizinkan | ✅ Berhasil |
| 49 | COMP-03 | Status Lamaran | Ubah status Dikirim → Diproses (US8) | Berhasil, riwayat bertambah | ✅ Berhasil |
| 50 | COMP-04 | Validasi | Ubah ke Wawancara tanpa jadwal & lokasi | Pesan 'Jadwal wawancara wajib diisi' | ✅ Berhasil |
| 51 | COMP-05 | Validasi | Menolak lamaran tanpa catatan | Pesan 'Catatan wajib diisi saat menolak' | ✅ Berhasil |
| 52 | COMP-06 | Status Lamaran | Ubah ke Wawancara dengan jadwal valid | Berhasil, jadwal tersimpan | ✅ Berhasil |
| 53 | COMP-07 | Status Lamaran | Pelamar melihat perubahan status & jadwal (US8) | Status Wawancara + riwayat + undangan | ✅ Berhasil |
| 54 | COMP-08 | Integritas Data | Hapus lowongan yang sudah punya pelamar | Ditolak, sarankan tutup lowongan | ✅ Berhasil |
| 55 | COMP-09 | Validasi | Buat lowongan: gaji maks < min, deadline lampau, deskripsi pendek, tanpa skill wajib (US7) | Pesan validasi tiap aturan termasuk 'minimal 1 skill wajib' | ✅ Berhasil |
| 56 | COMP-10 | CRUD Lowongan | Buat lowongan valid + 1 skill wajib & 1 opsional (A5) | Tersimpan, gaji Rp7.500.000 – Rp10.000.000, skill tampil | ✅ Berhasil |
| 57 | COMP-11 | CRUD Lowongan | Edit judul lowongan | Judul berubah | ✅ Berhasil |
| 58 | COMP-12 | CRUD Lowongan | Tutup lowongan | Status Ditutup | ✅ Berhasil |
| 59 | COMP-13 | CRUD Lowongan | Hapus lowongan tanpa pelamar | Lowongan terhapus | ✅ Berhasil |
| 60 | COMP-14 | Verifikasi | Perusahaan belum terverifikasi membuka lowongan (US9) | Disimpan sebagai Draf | ✅ Berhasil |
| 61 | COMP-15 | Keamanan (Upload) | Unggah logo SVG (berpotensi XSS) | Ditolak, hanya JPG/PNG/WEBP | ✅ Berhasil |
| 62 | COMP-16 | Validasi | Tahun berdiri di masa depan | Pesan validasi tahun berdiri | ✅ Berhasil |
| 63 | COMP-17 | Profil | Simpan profil perusahaan (industri, kota, skala) (A4) | Tersimpan | ✅ Berhasil |
| 64 | COMP-18 | Laporan | Perusahaan membuka laporan miliknya (A10) | Rekap status & pelamar per lowongan | ✅ Berhasil |
| 65 | COMP-19 | Laporan | Unduh laporan perusahaan format PDF | File PDF | ✅ Berhasil |
| 66 | ADM-01 | Verifikasi | Admin memverifikasi perusahaan baru (US9) | Terverifikasi + perusahaan diberi notifikasi | ✅ Berhasil |
| 67 | ADM-02 | Keamanan (XSS) | Deskripsi berisi <script> tampil di halaman publik | Di-escape, tidak dieksekusi | ✅ Berhasil |
| 68 | MST-01 | Data Master | Tambah industri dengan nama yang sudah ada | Pesan 'sudah terdaftar' | ✅ Berhasil |
| 69 | MST-02 | Data Master | Tambah industri baru | Tersimpan | ✅ Berhasil |
| 70 | MST-03 | Validasi | Tambah kota dengan pulau di luar pilihan | Ditolak validasi | ✅ Berhasil |
| 71 | MST-04 | Data Master | Tambah kota baru | Tersimpan | ✅ Berhasil |
| 72 | MST-05 | Data Master | Tambah pendidikan baru | Tersimpan | ✅ Berhasil |
| 73 | MST-06 | Validasi | Tambah skill: tipe soft tetapi kategori Programming | Pesan konsistensi tipe & kategori | ✅ Berhasil |
| 74 | MST-07 | Data Master | Tambah skill + prasyarat (Git) | Tersimpan | ✅ Berhasil |
| 75 | MST-08 | Validasi | Skill dijadikan prasyarat dirinya sendiri | Ditolak | ✅ Berhasil |
| 76 | MST-09 | Validasi | Tambah kursus dengan rating 6 | Pesan rating antara 0–5 | ✅ Berhasil |
| 77 | MST-10 | Data Master | Tambah kursus (harga format 149.000) + skill yang diajarkan | Tersimpan, harga Rp149.000 | ✅ Berhasil |
| 78 | MST-11 | Data Master | Tambah sertifikasi + skill yang divalidasi | Tersimpan | ✅ Berhasil |
| 79 | MST-12 | Data Master | Tambah kategori pekerjaan + skill essential | Tersimpan | ✅ Berhasil |
| 80 | MST-13 | Integritas Data | Hapus skill yang masih dipakai lowongan & pencari kerja | Ditolak | ✅ Berhasil |
| 81 | MST-14 | Data Master | Hapus kategori pekerjaan yang belum dipakai | Terhapus | ✅ Berhasil |
| 82 | MST-16 | Data Riil | Data master skill menampilkan sumber ESCO & persentil permintaan O*NET | Kolom ESCO = broader, permintaan global terisi | ✅ Berhasil |
| 83 | MST-15 | Keamanan | Membuka jenis data master yang tidak terdaftar | HTTP 404 | ✅ Berhasil |
| 84 | ADM-03 | CRUD Pengguna | Admin menambah pengguna (role admin) | Tersimpan | ✅ Berhasil |
| 85 | ADM-04 | CRUD Pengguna | Edit nama & no. HP pengguna | Data berubah | ✅ Berhasil |
| 86 | ADM-05 | Autentikasi | Akun dinonaktifkan admin mencoba login | Login ditolak | ✅ Berhasil |
| 87 | ADM-06 | CRUD Pengguna | Hapus pengguna | Terhapus | ✅ Berhasil |
| 88 | ADM-07 | Hak Akses | Admin menghapus akunnya sendiri | Ditolak | ✅ Berhasil |
| 89 | ADM-08 | Laporan | Filter laporan: tanggal akhir < tanggal awal | Pesan validasi tanggal | ✅ Berhasil |
| 90 | ADM-09 | Laporan | Laporan per periode (US10) | Lowongan aktif, lamaran per status, pelamar per perusahaan | ✅ Berhasil |
| 91 | ADM-10 | Laporan | Unduh laporan PDF (US10) | File PDF valid | ✅ Berhasil |
| 92 | ADM-11 | Laporan | Unduh laporan Excel (US10) | File .xlsx dengan 3 sheet | ✅ Berhasil |
| 93 | ADM-12 | Keamanan (CSV/Formula Injection) | Nama pelamar diawali '=' muncul di Excel | Diberi awalan ' (tidak dieksekusi) | ✅ Berhasil |
| 94 | RES-01 | Ketahanan | Neo4j mati → buka halaman Rekomendasi | Pesan 'layanan rekomendasi tidak tersedia' | ✅ Berhasil |
| 95 | RES-02 | Ketahanan | Neo4j mati → buka Dashboard Pasar Kerja | Halaman tampil dengan pesan, tidak error | ✅ Berhasil |
| 96 | RES-04 | Ketahanan | Neo4j mati → perusahaan membuka Kandidat Terbaik | Halaman tampil dengan pesan, tidak error | ✅ Berhasil |
| 97 | RES-03 | Ketahanan | Neo4j mati → detail lowongan (Modul A) tetap berjalan | Halaman tampil normal | ✅ Berhasil |
| 98 | SEEK-15 | Status Lamaran | Pelamar membatalkan lamaran | Status Dibatalkan, perusahaan diberi notifikasi | ✅ Berhasil |
| 99 | SEEK-16 | Status Lamaran | Perusahaan mengubah lamaran yang sudah dibatalkan | Ditolak (status final) | ✅ Berhasil |
| 100 | AUTH-15 | Autentikasi | Logout | Sesi berakhir | ✅ Berhasil |

**Total: 100 skenario — 100 berhasil, 0 gagal.**