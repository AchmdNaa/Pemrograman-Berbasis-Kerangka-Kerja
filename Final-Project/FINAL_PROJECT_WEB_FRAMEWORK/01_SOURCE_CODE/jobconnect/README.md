# JobConnect (source code)

Aplikasi Laravel 13 untuk Final Project PBKK (Modul A) dan RSBP (Modul B, Neo4j). Dokumentasi lengkap ada di [README utama](../../README.md) dan [Dokumentasi RSBP](../../03_DOKUMENTASI/Dokumentasi_RSBP_Neo4j.md).

## Menjalankan

```bash
composer install
cp .env.example .env          # atur DB_* (MySQL) dan NEO4J_* (Neo4j)
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan graph:sync           # isi Neo4j (lewati bila Neo4j belum ada; Modul A tetap jalan)
php artisan serve
```

Akun demo (password `Password123`): `admin@jobconnect.test`, `hr@nusantaradigital.test`, `najwa@mail.test`, `founder@startupbaru.test`.

## Pengujian

```bash
php artisan migrate:fresh --seed && php artisan serve --port=8090
python tests/blackbox/blackbox_test.py http://127.0.0.1:8090 --neo4j-off
```

## Struktur penting

- `app/Http/Controllers/{Admin,Company,Seeker}` — controller per peran; `Graph/` — halaman Modul B
- `app/Http/Requests` — Form Request seluruh form
- `app/Support/MasterData.php` — konfigurasi CRUD generik 7 data master
- `app/Services/ApplicationService.php`, `ReportService.php` — lamaran (transaksi) & laporan PDF/Excel
- `app/Services/Graph/` — `Neo4jClient`, `GraphSyncService` (B1), `GraphQueries` (Q1–Q8, explorer)
- `app/Observers/GraphObserver.php`, `app/Console/Commands/GraphSync.php` — sinkronisasi MySQL → Neo4j
- `app/Policies`, `app/Http/Middleware/EnsureRole.php` — otorisasi & peran
- `database/migrations`, `database/seeders` — skema 18 tabel PRD + data contoh deterministik
- `tests/blackbox` — skrip & hasil pengujian black-box (100 skenario)
