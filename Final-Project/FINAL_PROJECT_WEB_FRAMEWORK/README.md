# JobConnect — Sistem Informasi Lowongan Kerja Berbasis Skill

Final Project **Pemrograman Berbasis Kerangka Kerja (PBKK D 2026)** dan **Reasoning System Berbasis Pengetahuan (RSBP)** — Departemen Teknik Informatika ITS. Disusun berdasarkan dokumen PRD JobConnect.

JobConnect mempertemukan **pencari kerja** dengan **perusahaan terverifikasi** berdasarkan **skill**.

- **Perusahaan** memasang lowongan beserta skill wajib/opsional dan level minimumnya, lalu menyeleksi pelamar.
- **Pencari kerja** mengisi profil, skill (level 1–5), dan CV, lalu melamar dan memantau status lamarannya.
- **Admin** mengelola 7 data master, memverifikasi perusahaan, dan mengunduh laporan PDF/Excel.

Di atas data MySQL itu, **Modul B (Neo4j)** membangun *knowledge graph* untuk delapan kueri penalaran:

- rekomendasi lowongan dengan skor kecocokan,
- skill gap beserta kursus termurah,
- jalur karier (Dijkstra),
- skill strategis (PageRank),
- dan kueri lainnya (lihat [Modul B](#modul-b--rsbp-neo4j)).

| | |
|---|---|
| Framework | Laravel 13 (PHP 8.3) |
| Database | MySQL 8 / MariaDB 10.4+ (Modul A) · Neo4j 5 + GDS opsional (Modul B) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, Chart.js, vis-network |
| Ekspor | dompdf (PDF), OpenSpout (Excel .xlsx) |
| Peran | Admin · Perusahaan · Pencari Kerja (+ Tamu) |
| Tabel | 18 tabel inti PRD + 3 tabel pendukung (+ tabel sistem Laravel) |
| Graph | 10 label berhierarki · 14 tipe relasi · 281 node · ±1.750 relasi |
| Data riil | Skill, okupasi & relasi skill dari **ESCO v1.2.1** dan **O\*NET 31.0**; data transaksi sintetis terkalibrasi |
| Pengujian | 100 skenario black-box otomatis — **100/100 lulus** |

## Anggota Kelompok

**Web Framework (Modul A)**

| No | Nama | NRP | Peran |
|---|---|---|---|
| 1 | Achmad Najwa Ma'ruf | 5025231265 | Backend, database, Form Request, laporan |
| 2 | Derryell J. E. Pandiangan | 5025241175 | Frontend, dashboard, alur lamaran, pengujian |

**RSBP (Modul B)**

| Nama | Tanggung jawab |
|---|---|
| Achmad Najwa Ma'ruf | B1 Sinkronisasi + penalaran TRANSISI_KE, Q5 Jalur karier (Dijkstra), Q7 Skill strategis (PageRank), B10 Graph explorer, Kandidat terbaik |
| Derryell J. E. Pandiangan | Q1 Rekomendasi lowongan, Q2 Skill gap & kursus |
| Bima Novrifa Ananditya | Q6 Pelatihan skill pembuka lowongan, Q8 Pivot karier personal |
| Nabil Jamal Sungkar | Q3 Skill per industri, Q4 Skill langka |

## Daftar Isi

- [Struktur Folder](#struktur-folder)
- [Fitur Modul A](#fitur-modul-a)
- [Modul B — RSBP (Neo4j)](#modul-b--rsbp-neo4j)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Perancangan](#perancangan)
- [Keamanan](#keamanan)
- [Pengujian](#pengujian)
- [Tampilan](#tampilan)

## Struktur Folder

```
FINAL_PROJECT_WEB_FRAMEWORK/
├── 01_SOURCE_CODE/jobconnect/           # aplikasi Laravel (Modul A + Modul B)
├── 02_DATABASE/
│   ├── database.sql                     # struktur + data contoh (MySQL/MariaDB)
│   └── ERD.png                          # 21 tabel
├── 03_DOKUMENTASI/
│   ├── UseCase.png
│   ├── ActivityDiagram.png              # melamar kerja → keputusan
│   ├── ActivityDiagram_Lowongan.png     # verifikasi perusahaan → publikasi lowongan
│   ├── Skema_Graph_Neo4j.png            # skema knowledge graph Modul B
│   ├── Dokumentasi_RSBP_Neo4j.md        # skema graph, sinkronisasi, Q1–Q8 + penalaran
│   ├── Screenshot/                      # tangkapan layar (desktop & ponsel; 50–58 = Modul B dengan Neo4j + GDS aktif)
│   ├── Neo4j_Browser/                   # bukti skema, jumlah node/relasi, hierarki label di Neo4j Browser
│   └── sumber-diagram/                  # sumber diagram (HTML, Graphviz DOT, generator ERD)
├── 04_LAPORAN/Laporan_Final_Project.pdf (+ .docx, format Template TA ITS)
├── 05_VIDEO_DEMO/                       # naskah video & panduan presentasi
├── 06_RSBP/                             # laporan Final Project RSBP (mata kuliah pasangan)
└── README.md
```

## Fitur Modul A

| Kode PRD | Fitur |
|---|---|
| A1 | Registrasi (pencari kerja / perusahaan dengan industri & kota), login dengan rate limit, logout, **lupa & reset password** |
| A2 | Middleware peran `role:admin`, `role:company`, `role:seeker` + Policy anti-IDOR |
| A3 | CRUD **7 data master**: industri, kota, pendidikan, kategori pekerjaan (+ skill essential/optional), skill (+ prasyarat), kursus (+ skill & level hasil), sertifikasi (+ skill) |
| A4 | Profil perusahaan (industri, kota, skala startup/korporasi, logo) + verifikasi admin |
| A5 | CRUD lowongan dengan **skill wajib/opsional dan level minimum** (minimal 1 skill wajib); draf otomatis bila perusahaan belum terverifikasi |
| A6 | Profil pencari kerja (kota, pendidikan, IPK, pengalaman, gaji harapan), **skill level 1–5**, CV PDF privat |
| A7 | Pencarian & filter lowongan: kata kunci, kota, kategori pekerjaan, tipe kerja, sistem kerja, gaji minimal |
| A8 | Alur status lamaran berbasis *state machine* + riwayat + notifikasi + jadwal wawancara |
| A9 | Dashboard per peran (statistik, grafik, rekomendasi singkat dari Neo4j) |
| A10 | Laporan per periode: lowongan aktif, lamaran per status, pelamar per perusahaan — **PDF** dan **Excel (3 sheet)**; laporan khusus perusahaan |
| A11 | Form Request di setiap form, pesan validasi berbahasa Indonesia |

**Alur status lamaran** (diperiksa di server, tidak bisa dilompati):

```
Dikirim → Diproses → Wawancara → Diterima / Ditolak
   │          └─────────────────→ Diterima / Ditolak
   └──→ Ditolak
Dikirim / Diproses / Wawancara → Dibatalkan (oleh pelamar)
```

## Modul B — RSBP (Neo4j)

![Skema Graph](03_DOKUMENTASI/Skema_Graph_Neo4j.png)

| Kode | Fitur | Halaman |
|---|---|---|
| B1 | Sinkronisasi MySQL → Neo4j: observer (MERGE otomatis) + `php artisan graph:sync`, constraint unik, penalaran relasi `TRANSISI_KE` | otomatis / Graph Explorer |
| Q1 | Rekomendasi lowongan + skor kecocokan skill | Pencari Kerja → Rekomendasi |
| Q2 | Skill gap untuk pekerjaan target + kursus termurah + sertifikasi | Pencari Kerja → Skill Gap & Kursus |
| Q3 | 5 skill paling dicari per industri | Admin → Pasar Kerja |
| Q4 | Skill paling langka (permintaan vs pasokan) | Admin → Pasar Kerja |
| Q5 | Jalur karier tercepat (Dijkstra / Cypher) | Pencari Kerja → Jalur Karier |
| Q6 | Pelatihan skill yang paling banyak membuka lowongan tanpa kandidat siap (penalaran what-if + prasyarat) | Admin → Pasar Kerja |
| Q7 | Skill paling strategis (PageRank / Cypher) | Admin → Pasar Kerja |
| Q8 | Rekomendasi pivot karier personal berbasis rantai prasyarat (`PRASYARAT_DARI*1..2`) dan lowongan aktif | Pencari Kerja → Pivot Karier |
| B10 | Graph explorer interaktif + sinkron ulang | Admin → Graph Explorer |
| + | **Rekomendasi kandidat terbaik** untuk satu lowongan (kebalikan Q1) | Perusahaan → Lowongan → Kandidat terbaik |

Cara kerja Modul B:

- Setiap halaman Modul B menampilkan **kueri Cypher** yang dijalankan (bisa disalin) beserta visualisasi graph-nya.
- Q5 dan Q7 memakai plugin GDS bila terpasang. Tanpa GDS, sistem otomatis memakai versi Cypher biasa.
- Jika Neo4j mati, seluruh Modul A tetap berjalan, dan halaman Modul B menampilkan *"Layanan rekomendasi tidak tersedia"*.

Penjelasan lengkap (pemetaan tabel → label, properti, penalaran tiap kueri) ada di [`03_DOKUMENTASI/Dokumentasi_RSBP_Neo4j.md`](03_DOKUMENTASI/Dokumentasi_RSBP_Neo4j.md).

## Sumber Data Riil

Master data skill dan pekerjaan bersumber dari taksonomi resmi:

- **ESCO v1.2.1** (European Commission): konsep skill, okupasi + kode ISCO-08, relasi okupasi–skill *essential/optional*, dan soft skill transversal.
- **O\*NET 31.0** (U.S. Department of Labor, CC BY 4.0): teknologi *Hot Technology / In Demand* per okupasi, dan Job Zone.

Setiap skill, posisi, dan relasi menyimpan **jejak asal-usul**: kecocokan konsep ESCO (exact/broader/none), sumber relasi (ESCO / O\*NET / kurasi), dan angka dukungan prasyarat. Hasilnya, **131 dari 138 relasi posisi–skill (95%) didukung data riil**, sedangkan 7 relasi adalah kurasi tim. Data talenta, perusahaan, lowongan, dan lamaran tetap sintetis tetapi mengacu ke master data tersebut. Detail dan skrip pembangkitnya ada di [`01_SOURCE_CODE/jobconnect/database/data/builder`](01_SOURCE_CODE/jobconnect/database/data/builder/README.md).

> This service uses the ESCO classification of the European Commission.

## Instalasi

Prasyarat: PHP ≥ 8.3 (ekstensi pdo_mysql, mbstring, fileinfo, gd, zip), Composer, MySQL/MariaDB, dan Neo4j 5 (opsional, untuk Modul B).

```bash
git clone https://github.com/AchmdNaa/Pemrograman-Berbasis-Kerangka-Kerja.git
cd Pemrograman-Berbasis-Kerangka-Kerja/Final-Project/FINAL_PROJECT_WEB_FRAMEWORK/01_SOURCE_CODE/jobconnect

composer install
cp .env.example .env            # isi DB_* dan NEO4J_*
php artisan key:generate

# buat database kosong: CREATE DATABASE jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
php artisan migrate --seed      # struktur + data contoh + file CV contoh
php artisan storage:link
php artisan graph:sync          # isi Neo4j dari MySQL (Modul B); --stats = lihat statistik saja
php artisan serve               # http://127.0.0.1:8000
```

Neo4j cepat dengan Docker:

```bash
docker run -d --name neo4j -p 7474:7474 -p 7687:7687 \
  -e NEO4J_AUTH=neo4j/jobconnect123 -e NEO4J_PLUGINS='["graph-data-science"]' neo4j:5
```

Lalu isi `.env` dengan `NEO4J_URL=http://127.0.0.1:7474`, `NEO4J_USERNAME=neo4j`, dan `NEO4J_PASSWORD=jobconnect123`.

**Alternatif impor SQL** (tanpa migrate):

```bash
mysql -u root -p jobconnect < ../../02_DATABASE/database.sql
php artisan db:seed --class=SampleFilesSeeder
php artisan graph:sync
```

## Akun Demo

Semua password: `Password123`

| Peran | Email | Catatan |
|---|---|---|
| Admin | `admin@jobconnect.test` | data master, laporan, pasar kerja, graph explorer |
| Perusahaan (terverifikasi) | `hr@nusantaradigital.test` | PT Nusantara Digital Solusi |
| Perusahaan (belum terverifikasi) | `founder@startupbaru.test` | lowongan otomatis draf |
| Pencari kerja | `najwa@mail.test` | Data Analyst; sengaja tanpa Power BI & Tableau agar skill gap muncul |

## Perancangan

### ERD

![ERD](02_DATABASE/ERD.png)

| Kelompok | Tabel |
|---|---|
| Data master (A3) | `industries`, `cities`, `educations`, `job_categories`, `skills`, `skill_prerequisites`, `job_category_skill`, `courses`, `course_skill`, `certifications`, `certification_skill` |
| Akun & profil | `users`, `companies`, `seeker_profiles`, `seeker_skill` |
| Transaksi | `job_postings`, `job_posting_skill`, `applications` |
| Pendukung | `application_status_histories` (audit trail), `saved_jobs`, `user_notifications` |

### Use Case Diagram

![Use Case](03_DOKUMENTASI/UseCase.png)

### Activity Diagram

![Activity Diagram](03_DOKUMENTASI/ActivityDiagram.png)

![Activity Diagram Lowongan](03_DOKUMENTASI/ActivityDiagram_Lowongan.png)

### Arsitektur Kode

```
Browser → routes/web.php → Middleware (auth, role, throttle, CSRF)
        → Controller → Form Request (validasi) + Policy (otorisasi)
        → Service (ApplicationService, ReportService) → Eloquent → MySQL
                         └─ Observer → GraphSyncService → Neo4j (HTTP Query API)
        → Graph controller → GraphQueries (Q1–Q8) → Neo4jClient → Neo4j
        → View Blade + Bootstrap 5 (+ vis-network untuk graph)
```

| Lokasi | Isi |
|---|---|
| `app/Http/Controllers/{Admin,Company,Seeker,Graph}` | controller per peran & Modul B |
| `app/Http/Requests` | Form Request seluruh form (A11) |
| `app/Support/MasterData.php` | konfigurasi 7 data master (field, aturan, pivot) untuk CRUD generik |
| `app/Policies` | `ApplicationPolicy`, `JobPostingPolicy` (anti-IDOR) |
| `app/Services/ApplicationService.php` | lamar, ubah status, batal (transaksi + riwayat + notifikasi) |
| `app/Services/ReportService.php` | laporan PDF (dompdf) & Excel (OpenSpout) |
| `app/Services/Graph/*` | `Neo4jClient`, `GraphSyncService` (B1), `GraphQueries` (Q1–Q8, explorer) |
| `app/Observers/GraphObserver.php`, `app/Console/Commands/GraphSync.php` | sinkronisasi otomatis & manual |
| `tests/blackbox/blackbox_test.py` | pengujian black-box otomatis |

## Keamanan

| Ancaman | Penanganan |
|---|---|
| Brute force login | RateLimiter per email+IP + limiter `login`, `register`, `lupa-password` |
| Password bocor | bcrypt, minimal 8 karakter huruf+angka; token reset sekali pakai, berlaku 60 menit; pesan reset tidak membocorkan email terdaftar |
| CSRF | `@csrf` di semua form; tanpa token → HTTP 419 |
| XSS | Blade `{{ }}` auto-escape; logo SVG ditolak; label graph di-escape oleh vis-network |
| SQL / Cypher injection | Eloquent (parameter binding), filter divalidasi `exists`/whitelist; semua kueri Neo4j memakai parameter `$...` |
| IDOR | Policy memeriksa kepemilikan lamaran, CV, dan lowongan |
| Upload berbahaya | validasi MIME asli, batas ukuran, nama acak, CV di disk privat |
| Session fixation | `session()->regenerate()` setelah login |
| Formula injection | sel Excel diawali `= + - @` diberi awalan `'` |
| Ketersediaan | Neo4j mati tidak menjatuhkan Modul A (status di-cache, pesan ramah) |

## Pengujian

100 skenario black-box otomatis, mencakup:

- autentikasi dan reset password,
- hak akses dan IDOR,
- pencarian dan filter,
- profil dan skill (level 1–5, skill ganda/tidak valid),
- lamaran dan alur status,
- lowongan (gaji, deadline, minimal 1 skill wajib),
- 7 data master (duplikat, prasyarat diri sendiri, konsistensi tipe skill, hapus data terpakai),
- verifikasi, laporan PDF/Excel,
- keamanan: CSRF, SQLi, XSS, upload, brute force, formula injection,
- ketahanan saat Neo4j mati.

```bash
php artisan migrate:fresh --seed
php artisan serve --port=8090
pip install requests
python tests/blackbox/blackbox_test.py http://127.0.0.1:8090 --neo4j-off   # --neo4j-off: sertakan uji ketahanan
```

Hasil: [`01_SOURCE_CODE/jobconnect/tests/blackbox/hasil_pengujian.md`](01_SOURCE_CODE/jobconnect/tests/blackbox/hasil_pengujian.md) — **100 dari 100 skenario berhasil**.

## Tampilan

| Detail lowongan + kecocokan skill | Profil & skill pencari kerja |
|---|---|
| ![](03_DOKUMENTASI/Screenshot/12-detail-lowongan-kecocokan.png) | ![](03_DOKUMENTASI/Screenshot/11-seeker-profil-skill.png) |
| **Form lowongan + skill wajib/opsional** | **Data master skill** |
| ![](03_DOKUMENTASI/Screenshot/23-company-form-lowongan-skill.png) | ![](03_DOKUMENTASI/Screenshot/33-admin-master-skill.png) |
| **Dashboard admin** | **Laporan PDF/Excel** |
| ![](03_DOKUMENTASI/Screenshot/30-admin-dashboard.png) | ![](03_DOKUMENTASI/Screenshot/39-admin-laporan.png) |

Semua tangkapan layar ada di [`03_DOKUMENTASI/Screenshot`](03_DOKUMENTASI/Screenshot).

## Video Demo

`05_VIDEO_DEMO/Video_Demo.mp4` — [tautan video]
