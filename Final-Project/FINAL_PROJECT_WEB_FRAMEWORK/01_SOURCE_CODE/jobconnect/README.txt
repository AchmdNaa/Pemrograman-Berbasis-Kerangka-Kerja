JOBCONNECT - SISTEM INFORMASI LOWONGAN KERJA BERBASIS SKILL
Final Project RSBP (Neo4j) + PBKK (Laravel) - Teknik Informatika ITS 2026
=====================================================================

ANGGOTA RSBP DAN KUERI
  Derryell J. E. Pandiangan  : Q1 Rekomendasi lowongan, Q2 Skill gap + kursus
  Achmad Najwa Ma'ruf        : B1 Sinkronisasi MySQL->Neo4j, Q3 Skill per industri, Q4 Skill langka
  Bima Novrifa Ananditya     : Q5 Jalur karier (Dijkstra), Q6 Kota kekurangan talenta, B10 Graph explorer
  Nabil Jamal Sungkar        : Q7 Skill strategis (PageRank), Q8 Pekerjaan mirip (Node Similarity)
  Fitur tambahan             : Rekomendasi kandidat terbaik untuk lowongan (kebalikan Q1)

ISI FOLDER
  app/Services/Graph/GraphQueries.php    -> semua kueri Cypher Q1-Q8 + kandidat
  app/Services/Graph/GraphSyncService.php-> sinkronisasi MySQL -> Neo4j (B1) + penalaran TRANSISI_KE
  database/data/referensi_esco_onet.json -> data riil skill & pekerjaan (ESCO v1.2.1 + O*NET 31.0)
  database/data/builder/                 -> skrip pembangkit data riil + penjelasan sumber
  jobconnect_graph.cypher                -> dump graph Neo4j (hasil php artisan graph:export)

KEBUTUHAN
  - PHP 8.3+ (ekstensi pdo_mysql, mbstring, fileinfo, gd, zip), Composer
  - MySQL 8 / MariaDB 10.4+
  - Neo4j 5.x atau 2025+/2026+ (Neo4j Desktop, Docker, atau Homebrew)
  - Opsional: plugin Graph Data Science (GDS). Tanpa GDS, Q5/Q7/Q8 otomatis memakai versi Cypher biasa.

CARA MENJALANKAN
  1. composer install
  2. cp .env.example .env   lalu isi:
       DB_DATABASE=jobconnect  DB_USERNAME=root  DB_PASSWORD=
       NEO4J_URL=http://127.0.0.1:7474
       NEO4J_USERNAME=neo4j    NEO4J_PASSWORD=<password neo4j>
  3. php artisan key:generate
  4. Buat database kosong:  CREATE DATABASE jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  5. php artisan migrate --seed
  6. php artisan storage:link
  7. Nyalakan Neo4j, lalu:  php artisan graph:sync
       (php artisan graph:sync --stats  = hanya melihat jumlah node & relasi)
  8. php artisan serve   lalu buka http://127.0.0.1:8000

  Alternatif tanpa MySQL seeder: impor langsung dump graph ke Neo4j
       cypher-shell -u neo4j -p <password> -f jobconnect_graph.cypher

AKUN DEMO (password semua: Password123)
  admin@jobconnect.test      -> Pasar Kerja (Q3,Q4,Q6,Q7), Graph Explorer (B10), Data Master
  najwa@mail.test            -> Rekomendasi (Q1), Skill Gap (Q2), Jalur Karier (Q5), Pekerjaan Mirip (Q8)
  hr@nusantaradigital.test   -> Lowongan -> Kandidat terbaik

UKURAN GRAPH
  10 label utama berhierarki (contoh Skill:HardSkill:Security), 14 tipe relasi,
  281 node, +-1.750 relasi. Detail skema & penalaran: 03_DOKUMENTASI/Dokumentasi_RSBP_Neo4j.md

SUMBER DATA
  This service uses the ESCO classification of the European Commission.
  O*NET 31.0 Database, U.S. Department of Labor/ETA, CC BY 4.0.
  Data talenta, perusahaan, lowongan, dan lamaran adalah data sintetis yang mengacu pada data master riil.

JIKA NEO4J MATI
  Seluruh fitur Laravel (Modul A) tetap berjalan; halaman Neo4j menampilkan
  "Layanan rekomendasi tidak tersedia". Jalankan Neo4j lalu php artisan graph:sync.
