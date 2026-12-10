# Dokumentasi Modul B — Reasoning System Berbasis Pengetahuan (Neo4j)

**JobConnect: Sistem Informasi Lowongan Kerja Berbasis Skill**
Mata kuliah Reasoning System Berbasis Pengetahuan (RSBP) · Teknik Informatika ITS · 2026

| Anggota | Tanggung jawab |
|---|---|
| Derryell J. E. Pandiangan | Q1 Rekomendasi lowongan, Q2 Skill gap + kursus |
| Achmad Najwa Ma'ruf | B1 Sinkronisasi MySQL → Neo4j, Q3 Skill per industri, Q4 Skill langka |
| Bima Novrifa Ananditya | Q5 Jalur karier (Dijkstra), Q6 Kota kekurangan talenta, B10 Graph explorer |
| Nabil Jamal Sungkar | Q7 Skill strategis (PageRank), Q8 Pekerjaan mirip (Node Similarity) |

---

## 1. Gambaran umum

Modul A (Laravel + MySQL) menyimpan data transaksi: akun, lowongan, lamaran, profil. Modul B memakai **Neo4j** sebagai *knowledge graph*. Graph ini menghubungkan talenta, skill, lowongan, pekerjaan, kursus, dan sertifikasi. Dengan relasi tersebut sistem bisa **menalar**, misalnya:

- seberapa cocok seorang talenta dengan suatu lowongan,
- skill apa yang masih kurang dan kursus termurah untuk menutupnya,
- jalur karier dengan biaya belajar paling kecil.

Pertanyaan seperti ini butuh penelusuran relasi berlapis. Di SQL, penelusuran semacam itu memerlukan banyak JOIN dan kueri rekursif.

**Prinsip arsitektur:**

1. **MySQL adalah sumber kebenaran.** Neo4j hanya berisi proyeksi data. Graph bisa dibangun ulang kapan saja dengan `php artisan graph:sync`.
2. **Modul A tidak bergantung pada Neo4j.** Jika Neo4j mati:
   - `Neo4jClient::available()` mendeteksinya. Statusnya di-cache 30 detik agar halaman tidak menunggu *timeout* berulang kali.
   - Halaman Modul B menampilkan pesan *"Layanan rekomendasi tidak tersedia"*.
   - Fitur lain tetap berjalan, dan ini diuji di skenario black-box RES-01 s.d. RES-03.
3. **Transparan.** Setiap halaman Modul B menampilkan kueri Cypher yang benar-benar dijalankan, dengan tombol salin. Hasilnya juga divisualisasikan sebagai graph (vis-network).
4. **Berjalan dengan atau tanpa GDS.** Q5, Q7, dan Q8 memakai plugin Graph Data Science bila terpasang. Bila tidak, sistem otomatis memakai versi Cypher murni. Mesin yang dipakai ditampilkan sebagai badge `GDS` / `Cypher`.

Komunikasi Laravel → Neo4j memakai **HTTP Query API** (`POST /db/{db}/query/v2`), dengan *fallback* ke `/db/{db}/tx/commit` untuk Neo4j 4.x/5.x lama. Dengan cara ini tidak dibutuhkan driver Bolt atau ekstensi PHP tambahan.

## 1a. Sumber data riil

Studi kasus memakai **data master riil** dan **data transaksi sintetis yang dikalibrasi**. Ketentuan RSBP membolehkan data sintetis selama ada referensi acuan.

| Sumber | Versi | Dipakai untuk | Lisensi |
|---|---|---|---|
| **ESCO** (European Skills, Competences, Qualifications and Occupations), European Commission | v1.2.1 | Konsep skill (URI), okupasi + kode ISCO-08, relasi okupasi–skill *essential/optional*, soft skill transversal | Pakai ulang gratis dengan atribusi: *"This service uses the ESCO classification of the European Commission."* |
| **O\*NET** Database, U.S. Department of Labor/ETA | 31.0 | Teknologi per okupasi (*Hot Technology*, *In Demand*), Job Zone, judul okupasi O\*NET-SOC | CC BY 4.0 |

**Cara pemakaian (setiap data punya jejak asal-usul):**

- **Skill.** Setiap node `:Skill` menyimpan atribut berikut:
  - `esco_uri` dan `esco_match`. Nilai `esco_match` adalah **exact** (konsep ESCO yang sama, 23 skill), **broader** (konsep ESCO lebih umum, misalnya Kotlin → *mobile device software frameworks*), atau **none** (tidak ada di ESCO, sumbernya O\*NET saja, misalnya Docker dan Kubernetes).
  - `onet_contoh` dan `permintaan_onet`, yaitu jumlah okupasi O\*NET yang memakai teknologi itu.
  - `permintaan_global`, yaitu persentil 0–100 di antara 48 skill. Persentil dipakai supaya skala tidak didominasi Excel (859 okupasi).
- **Pekerjaan.** Setiap node `:Pekerjaan` menyimpan `esco_uri`, `esco_match` (**exact**/**close**), `isco`, `onet_soc`, dan `job_zone`.
- **Relasi `BUTUH_SKILL {tipe, sumber}`.** `sumber` bernilai `ESCO`, `O*NET`, `ESCO+O*NET`, atau `kurasi`. Hasilnya, **131 dari 138 relasi (95%) didukung data riil** dan 7 relasi adalah kurasi tim yang dipertahankan karena relevan di industri:
  - QA Engineer–REST API
  - Engineering Manager–CI/CD dan Engineering Manager–Kubernetes
  - BI Analyst–ETL
  - Data Engineer–Docker
  - Data Scientist–NLP dan ML Engineer–NLP

  Kutipan bukti per relasi tersimpan di kolom `job_category_skill.evidence`.
- **Relasi `PRASYARAT_DARI {sumber, dukungan}`.** `dukungan` = P(prasyarat | skill), dihitung dari ko-okurensi okupasi O\*NET untuk 18 pasangan. Contohnya React → JavaScript = 1,0 dan Docker → Linux = 0,96. Sisanya 16 pasangan bersumber `kurasi`.
- **Data sintetis.** Talenta, perusahaan, lowongan, dan lamaran tetap sintetis. Skill lowongan diambil dari relasi di atas.

**Kueri pendukung provenance (bisa dipakai saat demo):**

```cypher
// Relasi pekerjaan–skill wajib yang hanya didukung kurasi tim
MATCH (j:Pekerjaan)-[b:BUTUH_SKILL {tipe: 'essential', sumber: 'kurasi'}]->(s:Skill)
RETURN j.nama AS pekerjaan, s.nama AS skill;

// Skill yang ramai secara global (O*NET) tetapi jarang diminta lowongan lokal
MATCH (s:Skill) WHERE s.permintaan_global >= 75
OPTIONAL MATCH (l:Lowongan {status: 'open'})-[:MEMBUTUHKAN]->(s)
RETURN s.nama AS skill, s.permintaan_global AS global, count(l) AS lowongan_lokal
ORDER BY lowongan_lokal ASC, global DESC;
```

**Keterbatasan:**

1. ESCO belum memuat banyak teknologi modern, sehingga sebagian skill hanya dipetakan ke konsep yang lebih umum.
2. O\*NET-SOC terlalu umum. Semua posisi developer berbagi kode yang sama, sehingga relasi tidak diambil mentah-mentah melainkan dikurasi berbasis bukti.
3. ESCO tidak menautkan soft skill ke okupasi, sehingga relasi soft skill memakai konsep transversal ESCO.
4. Angka `permintaan_onet` mencerminkan pasar Amerika Serikat. Karena itu persentil global ditampilkan berdampingan dengan permintaan lokal dari lowongan JobConnect.
5. Job Zone O\*NET hampir seragam (umumnya 4), sehingga level karier entry–lead tetap ditetapkan tim.
6. Sebagian okupasi ESCO hanya mendekati posisi JobConnect (`esco_match = close`).

**Pemetaan posisi:**

| Posisi JobConnect | Okupasi ESCO | O\*NET-SOC | Job Zone |
|---|---|---|---|
| Junior Web Developer | web developer (ISCO 2513) | 15-1254.00 — Web Developers | 3 |
| Frontend Developer | user interface developer (ISCO 2512) | 15-1254.00 — Web Developers | 3 |
| Backend Developer | software developer (ISCO 2512) | 15-1252.00 — Software Developers | 4 |
| Fullstack Developer | web developer (ISCO 2513) | 15-1252.00 — Software Developers | 4 |
| Mobile Developer | mobile application developer (ISCO 2514) | 15-1252.00 — Software Developers | 4 |
| QA Engineer | software tester (ISCO 2519) | 15-1253.00 — Software Quality Assurance Analysts and Testers | 4 |
| Senior Software Engineer | software architect (ISCO 2512) | 15-1252.00 — Software Developers | 4 |
| Engineering Manager | ICT operations manager (ISCO 1330) | 11-3021.00, 15-1299.09 — Computer and Information Systems Managers; Information Technology Project Managers | 4 |
| Junior Data Analyst | data analyst (ISCO 2511) | 15-2051.01 — Business Intelligence Analysts | 4 |
| Data Analyst | data analyst (ISCO 2511) | 15-2051.00 — Data Scientists | 4 |
| Business Intelligence Analyst | business intelligence manager (ISCO 2421) | 15-2051.01 — Business Intelligence Analysts | 4 |
| Data Engineer | data engineer (ISCO 2511) | 15-1243.01 — Data Warehousing Specialists | 4 |
| Data Scientist | data scientist (ISCO 2511) | 15-2051.00 — Data Scientists | 4 |
| Machine Learning Engineer | artificial intelligence engineer (ISCO 2511) | 15-2051.00 — Data Scientists | 4 |
| IT Support | ICT help desk agent (ISCO 3512) | 15-1232.00 — Computer User Support Specialists | 3 |
| System Administrator | ICT system administrator (ISCO 2522) | 15-1244.00 — Network and Computer Systems Administrators | 3 |
| DevOps Engineer | cloud DevOps engineer (ISCO 2512) | 15-1244.00, 15-1299.08 — Network and Computer Systems Administrators; Computer Systems Engineers/Architects | 3 |
| Cloud Engineer | cloud engineer (ISCO 2512) | 15-1241.00, 15-1299.08 — Computer Network Architects; Computer Systems Engineers/Architects | 4 |
| SOC Analyst | cyber incident responder (ISCO 2529) | 15-1212.00 — Information Security Analysts | 4 |
| Penetration Tester | ethical hacker (ISCO 2529) | 15-1299.04 — Penetration Testers | 4 |
| Security Engineer | ICT security administrator (ISCO 2529) | 15-1299.05 — Information Security Engineers | 4 |

**12 skill dengan `permintaan_onet` tertinggi:**

| Skill | Konsep ESCO | Contoh O\*NET | Okupasi O\*NET |
|---|---|---|---|
| Excel | use spreadsheets software | Microsoft Excel | 859 |
| SQL | SQL | Structured query language SQL | 151 |
| Python | Python (computer programming) | Python | 132 |
| Linux | — | Linux | 122 |
| JavaScript | JavaScript | JavaScript | 84 |
| HTML & CSS | CSS | Hypertext markup language HTML | 78 |
| Tableau | data visualisation software | Tableau | 73 |
| AWS | cloud technologies | Amazon Web Services AWS software | 52 |
| PHP | PHP | PHP | 47 |
| Git | tools for software configuration management | Git | 47 |
| SIEM | — | Splunk Enterprise | 40 |
| Go | — | Go | 28 |

Skrip pembangkit dan penjelasannya ada di `database/data/builder/`.

## 2. Skema graph

![Skema Graph Neo4j](Skema_Graph_Neo4j.png)

### 2.1 Label (10 label utama, berhierarki)

| Label utama | Sublabel | Sumber MySQL | Properti utama |
|---|---|---|---|
| `:Talenta` | `:FreshGraduate`, `:Profesional` | `seeker_profiles` + `users` | id, nama, tipe, pengalaman_tahun, ipk |
| `:Perusahaan` | `:Startup`, `:Korporasi` | `companies` | id, nama, ukuran, terverifikasi, tahun_berdiri |
| `:Industri` | – | `industries` | id, nama, sektor |
| `:Kota` | – | `cities` | id, nama, provinsi, pulau |
| `:Pendidikan` | – | `educations` | id, nama, jenjang |
| `:Pekerjaan` | – | `job_categories` | id, nama, level_karier, level_num, level_target, esco_uri, isco, onet_soc, job_zone |
| `:Lowongan` | – | `job_postings` | id, judul, slug, tipe_kerja, gaji_min, gaji_max, status, batas_lamaran |
| `:Skill` | `:HardSkill` (+ `:Programming` / `:DataAnalytics` / `:Cloud` / `:Security`), `:SoftSkill` | `skills` | id, nama, tipe, kategori, esco_uri, onet_contoh, permintaan_onet |
| `:Kursus` | `:Online`, `:Bootcamp` | `courses` | id, nama, penyedia, harga, durasi_jam, rating |
| `:Sertifikasi` | – | `certifications` | id, nama, penerbit, masa_berlaku_tahun |

Sublabel membuat kueri lebih ringkas. Contohnya, `MATCH (s:Security)` langsung menjangkau semua skill keamanan siber, dan `MATCH (t:FreshGraduate)` menjangkau talenta tanpa pengalaman. Sublabel diberikan tanpa APOC, memakai trik `FOREACH (_ IN CASE WHEN ... THEN [1] ELSE [] END | SET n:Label)`.

### 2.2 Relasi (14 tipe)

| Relasi | Arah | Properti | Sumber MySQL |
|---|---|---|---|
| `MEMILIKI_SKILL` | Talenta → Skill | level (1–5) | `seeker_skill` |
| `MELAMAR` | Talenta → Lowongan | id, status, tanggal | `applications` |
| `LULUSAN` | Talenta → Pendidikan | – | `seeker_profiles.education_id` |
| `TINGGAL_DI` | Talenta → Kota | – | `seeker_profiles.city_id` |
| `MEMBUTUHKAN` | Lowongan → Skill | wajib, level_min | `job_posting_skill` |
| `UNTUK_POSISI` | Lowongan → Pekerjaan | – | `job_postings.job_category_id` |
| `DIBUKA_OLEH` | Lowongan → Perusahaan | – | `job_postings.company_id` |
| `BERLOKASI_DI` | Lowongan/Perusahaan → Kota | – | `city_id` |
| `BERGERAK_DI` | Perusahaan → Industri | – | `companies.industry_id` |
| `BUTUH_SKILL` | Pekerjaan → Skill | tipe (essential/optional) | `job_category_skill` |
| `PRASYARAT_DARI` | Skill → Skill | – | `skill_prerequisites` (prasyarat → skill lanjutan) |
| `MENGAJARKAN` | Kursus → Skill | level_hasil | `course_skill` |
| `MEMVALIDASI` | Sertifikasi → Skill | – | `certification_skill` |
| `TRANSISI_KE` | Pekerjaan → Pekerjaan | skill_sama, skill_baru, biaya | **dihitung** (lihat 3.3) |

Data contoh hasil seeder adalah **281 node** dan **± 1.750 (dari tabel MySQL + 63 TRANSISI_KE hasil penalaran) relasi**.

## 3. B1 — Sinkronisasi MySQL → Neo4j (Achmad Najwa Ma'ruf)

### 3.1 Sinkron penuh: `php artisan graph:sync [--stats]`

`GraphSyncService::fullSync()` menjalankan langkah berikut:

1. Mengosongkan graph dengan `MATCH (n) DETACH DELETE n`.
2. Membuat constraint unik `id` untuk setiap label utama, misalnya `CREATE CONSTRAINT talenta_id IF NOT EXISTS FOR (n:Talenta) REQUIRE n.id IS UNIQUE`.
3. Mengirim data per tipe dalam *batch* `UNWIND $rows AS r MERGE (n:Label {id: r.id}) SET ...`. Urutannya: node master, lalu node transaksi, lalu relasi.
4. Menghitung relasi turunan `TRANSISI_KE`.
5. Opsi `--stats` mencetak jumlah node per label dan jumlah relasi per tipe.

Karena memakai `MERGE` berdasarkan `id`, perintah ini **idempoten**: menjalankannya berkali-kali tidak menggandakan data.

### 3.2 Sinkron inkremental: observer

`App\Observers\GraphObserver` didaftarkan pada 12 model, yaitu User, Industry, City, Education, Skill, JobCategory, Course, Certification, Company, JobPosting, SeekerProfile, dan Application.

- Event `saved`: memanggil `GraphSyncService::sync($model)`, yang menjalankan MERGE node beserta relasinya.
- Event `deleted`: memanggil `remove($model)`, yang menjalankan `DETACH DELETE`.
- Perubahan pivot, seperti skill lowongan atau skill pencari kerja, ikut tersinkron karena controller memanggil `touch()` pada induknya setelah `sync()` pivot.
- Kegagalan sinkron hanya dicatat ke log dan **tidak menggagalkan transaksi MySQL**, sesuai prinsip ketahanan.
- Sinkron otomatis bisa dimatikan dengan `NEO4J_SYNC_ON_CHANGE=false`. Seeder mematikannya lalu menyarankan `graph:sync` di akhir.

### 3.3 Penalaran turunan: `TRANSISI_KE`

Relasi ini **tidak ada di MySQL**. Relasi ini adalah pengetahuan yang disimpulkan dari data. Sebuah pekerjaan A dianggap bisa bertransisi ke pekerjaan B jika memenuhi dua syarat:

- `B.level_num − A.level_num ∈ {0, 1}`, artinya naik paling banyak satu jenjang (entry → junior → mid → senior → lead), dan
- A dan B berbagi **minimal 2 skill** pada `BUTUH_SKILL`.

Properti relasinya adalah:

- `skill_sama`: skill yang sudah dikuasai dari pekerjaan A,
- `skill_baru`: skill B yang tidak dibutuhkan A,
- `biaya = size(skill_baru) + 1`. Angka +1 adalah biaya dasar satu kali pindah posisi, supaya jalur yang lebih pendek tetap lebih disukai.

```cypher
UNWIND $rows AS r
MERGE (s:Skill {id: r.id})
SET s.nama = r.nama, s.tipe = r.tipe, s.kategori = r.kategori,
    s.esco_uri = r.esco_uri, s.esco_match = r.esco_match, s.onet_contoh = r.onet,
    s.permintaan_onet = r.permintaan, s.permintaan_global = r.persentil
REMOVE s:HardSkill:SoftSkill:Programming:DataAnalytics:Cloud:Security
FOREACH (_ IN CASE WHEN r.tipe = 'soft' THEN [1] ELSE [] END | SET s:SoftSkill)
FOREACH (_ IN CASE WHEN r.tipe = 'hard' THEN [1] ELSE [] END | SET s:HardSkill)
FOREACH (_ IN CASE WHEN r.kategori = 'programming' THEN [1] ELSE [] END | SET s:Programming)
FOREACH (_ IN CASE WHEN r.kategori = 'data_analytics' THEN [1] ELSE [] END | SET s:DataAnalytics)
FOREACH (_ IN CASE WHEN r.kategori = 'cloud' THEN [1] ELSE [] END | SET s:Cloud)
FOREACH (_ IN CASE WHEN r.kategori = 'security' THEN [1] ELSE [] END | SET s:Security)
CYPHER, ['rows' => $rows]);

        // (prasyarat)-[:PRASYARAT_DARI]->(skill lanjutan)
        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MATCH (s:Skill {id: r.id})
OPTIONAL MATCH (:Skill)-[old:PRASYARAT_DARI]->(s) DELETE old
WITH DISTINCT s, r
UNWIND r.prasyarat AS pr
MATCH (p:Skill {id: pr.id})
MERGE (p)-[x:PRASYARAT_DARI]->(s) SET x.sumber = pr.sumber, x.dukungan = pr.dukungan
CYPHER, ['rows' => $rows]);
    }

    private function jobCategories(Collection $items): void
    {
        $rows = $items->map(fn ($j) => [
'id' => $j->id, 'nama' => $j->name, 'level' => $j->career_level, 'level_num' => self::LEVEL_NUM[$j->career_level],
'level_target' => self::TARGET_LEVEL[$j->career_level],
'esco_uri' => $j->esco_uri, 'esco_match' => $j->esco_match, 'isco' => $j->isco_code, 'onet_soc' => $j->onet_soc, 'job_zone' => $j->job_zone,
'skills' => $j->skills->map(fn ($s) => ['id' => $s->id, 'tipe' => $s->pivot->type, 'sumber' => $s->pivot->source])->all(),
        ])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MERGE (j:Pekerjaan {id: r.id})
SET j.nama = r.nama, j.level_karier = r.level, j.level_num = r.level_num, j.level_target = r.level_target,
    j.esco_uri = r.esco_uri, j.esco_match = r.esco_match, j.isco = r.isco, j.onet_soc = r.onet_soc, j.job_zone = r.job_zone
WITH j, r
OPTIONAL MATCH (j)-[old:BUTUH_SKILL]->() DELETE old
WITH DISTINCT j, r
UNWIND r.skills AS sk
MATCH (s:Skill {id: sk.id})
MERGE (j)-[b:BUTUH_SKILL]->(s) SET b.tipe = sk.tipe, b.sumber = sk.sumber
CYPHER, ['rows' => $rows]);
    }

    private function courses(Collection $items): void
    {
        $rows = $items->map(fn ($c) => ['id' => $c->id, 'nama' => $c->name, 'penyedia' => $c->provider, 'tipe' => $c->type,
'harga' => $c->price, 'durasi' => $c->duration_hours, 'rating' => (float) $c->rating,
'skills' => $c->skills->map(fn ($s) => ['id' => $s->id, 'level' => $s->pivot->result_level])->all()])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MERGE (k:Kursus {id: r.id})
SET k.nama = r.nama, k.penyedia = r.penyedia, k.tipe = r.tipe, k.harga = r.harga, k.durasi_jam = r.durasi, k.rating = r.rating
REMOVE k:Online:Bootcamp
FOREACH (_ IN CASE WHEN r.tipe = 'online' THEN [1] ELSE [] END | SET k:Online)
FOREACH (_ IN CASE WHEN r.tipe = 'bootcamp' THEN [1] ELSE [] END | SET k:Bootcamp)
WITH k, r
OPTIONAL MATCH (k)-[old:MENGAJARKAN]->() DELETE old
WITH DISTINCT k, r
UNWIND r.skills AS sk
MATCH (s:Skill {id: sk.id})
MERGE (k)-[m:MENGAJARKAN]->(s) SET m.level_hasil = sk.level
CYPHER, ['rows' => $rows]);
    }

    private function certifications(Collection $items): void
    {
        $rows = $items->map(fn ($c) => ['id' => $c->id, 'nama' => $c->name, 'penerbit' => $c->issuer, 'masa' => $c->validity_years,
'skills' => $c->skills->pluck('id')->all()])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MERGE (c:Sertifikasi {id: r.id})
SET c.nama = r.nama, c.penerbit = r.penerbit, c.masa_berlaku_tahun = r.masa
WITH c, r
OPTIONAL MATCH (c)-[old:MEMVALIDASI]->() DELETE old
WITH DISTINCT c, r
UNWIND r.skills AS sid
MATCH (s:Skill {id: sid})
MERGE (c)-[:MEMVALIDASI]->(s)
CYPHER, ['rows' => $rows]);
    }

    private function companies(Collection $items): void
    {
        $rows = $items->map(fn ($c) => ['id' => $c->id, 'nama' => $c->name, 'ukuran' => $c->size, 'tahun' => $c->founded_year,
'terverifikasi' => (bool) $c->verified, 'industri' => $c->industry_id, 'kota' => $c->city_id])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MERGE (p:Perusahaan {id: r.id})
SET p.nama = r.nama, p.ukuran = r.ukuran, p.tahun_berdiri = r.tahun, p.terverifikasi = r.terverifikasi
REMOVE p:Startup:Korporasi
FOREACH (_ IN CASE WHEN r.ukuran = 'startup' THEN [1] ELSE [] END | SET p:Startup)
FOREACH (_ IN CASE WHEN r.ukuran = 'korporasi' THEN [1] ELSE [] END | SET p:Korporasi)
WITH p, r
OPTIONAL MATCH (p)-[old:BERGERAK_DI|BERLOKASI_DI]->() DELETE old
WITH DISTINCT p, r
OPTIONAL MATCH (i:Industri {id: r.industri})
FOREACH (_ IN CASE WHEN i IS NULL THEN [] ELSE [1] END | MERGE (p)-[:BERGERAK_DI]->(i))
WITH p, r
OPTIONAL MATCH (k:Kota {id: r.kota})
FOREACH (_ IN CASE WHEN k IS NULL THEN [] ELSE [1] END | MERGE (p)-[:BERLOKASI_DI]->(k))
CYPHER, ['rows' => $rows]);
    }

    private function postings(Collection $items): void
    {
        $rows = $items->map(fn ($p) => [
'id' => $p->id, 'judul' => $p->title, 'slug' => $p->slug, 'gaji_min' => $p->salary_min, 'gaji_max' => $p->salary_max,
'tipe' => $p->work_type, 'sistem' => $p->work_mode, 'pengalaman' => $p->min_experience, 'status' => $p->status,
'posting' => $p->posted_at?->toDateString(), 'batas' => $p->deadline->toDateString(),
'perusahaan' => $p->company_id, 'pekerjaan' => $p->job_category_id, 'kota' => $p->city_id,
'skills' => $p->skills->map(fn ($s) => ['id' => $s->id, 'wajib' => (bool) $s->pivot->is_required, 'level' => (int) $s->pivot->min_level])->all(),
        ])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MERGE (l:Lowongan {id: r.id})
SET l.judul = r.judul, l.slug = r.slug, l.gaji_min = r.gaji_min, l.gaji_max = r.gaji_max, l.tipe_kerja = r.tipe,
    l.sistem_kerja = r.sistem, l.pengalaman_min = r.pengalaman, l.status = r.status,
    l.tanggal_posting = r.posting, l.batas_lamaran = r.batas, l.perusahaan_id = r.perusahaan
WITH l, r
OPTIONAL MATCH (l)-[old:MEMBUTUHKAN|UNTUK_POSISI|DIBUKA_OLEH|BERLOKASI_DI]->() DELETE old
WITH DISTINCT l, r
MATCH (p:Perusahaan {id: r.perusahaan}), (j:Pekerjaan {id: r.pekerjaan}), (k:Kota {id: r.kota})
MERGE (l)-[:DIBUKA_OLEH]->(p)
MERGE (l)-[:UNTUK_POSISI]->(j)
MERGE (l)-[:BERLOKASI_DI]->(k)
WITH l, r
UNWIND r.skills AS sk
MATCH (s:Skill {id: sk.id})
MERGE (l)-[m:MEMBUTUHKAN]->(s) SET m.wajib = sk.wajib, m.level_min = sk.level
CYPHER, ['rows' => $rows]);
    }

    private function seekers(Collection $items): void
    {
        $rows = $items->map(fn ($t) => [
'id' => $t->id, 'nama' => $t->user?->name, 'tipe' => $t->seeker_type, 'pengalaman' => $t->years_experience,
'ipk' => $t->gpa, 'lulus' => $t->graduation_year, 'gaji' => $t->expected_salary,
'kota' => $t->city_id, 'pendidikan' => $t->education_id,
'skills' => $t->skills->map(fn ($s) => ['id' => $s->id, 'level' => (int) $s->pivot->level])->all(),
        ])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MERGE (t:Talenta {id: r.id})
SET t.nama = r.nama, t.tipe = r.tipe, t.pengalaman_tahun = r.pengalaman, t.ipk = r.ipk,
    t.tahun_lulus = r.lulus, t.gaji_harapan = r.gaji
REMOVE t:FreshGraduate:Profesional
FOREACH (_ IN CASE WHEN r.tipe = 'fresh_graduate' THEN [1] ELSE [] END | SET t:FreshGraduate)
FOREACH (_ IN CASE WHEN r.tipe = 'profesional' THEN [1] ELSE [] END | SET t:Profesional)
WITH t, r
OPTIONAL MATCH (t)-[old:MEMILIKI_SKILL|LULUSAN|TINGGAL_DI]->() DELETE old
WITH DISTINCT t, r
OPTIONAL MATCH (k:Kota {id: r.kota})
FOREACH (_ IN CASE WHEN k IS NULL THEN [] ELSE [1] END | MERGE (t)-[:TINGGAL_DI]->(k))
WITH t, r
OPTIONAL MATCH (e:Pendidikan {id: r.pendidikan})
FOREACH (_ IN CASE WHEN e IS NULL THEN [] ELSE [1] END | MERGE (t)-[g:LULUSAN]->(e) SET g.tahun = r.lulus, g.ipk = r.ipk)
WITH t, r
UNWIND r.skills AS sk
MATCH (s:Skill {id: sk.id})
MERGE (t)-[h:MEMILIKI_SKILL]->(s) SET h.level = sk.level
CYPHER, ['rows' => $rows]);
    }

    private function applications(Collection $items): void
    {
        $rows = $items->map(fn ($a) => ['id' => $a->id, 'talenta' => $a->seeker_profile_id, 'lowongan' => $a->job_posting_id,
'status' => $a->status, 'tanggal' => $a->applied_at?->toDateString()])->values()->all();

        $this->neo->run(<<<'CYPHER'
UNWIND $rows AS r
MATCH (t:Talenta {id: r.talenta}), (l:Lowongan {id: r.lowongan})
MERGE (t)-[m:MELAMAR {id: r.id}]->(l)
SET m.status = r.status, m.tanggal = r.tanggal
CYPHER, ['rows' => $rows]);
    }

    /**
     * TRANSISI_KE (a → b) dibuat jika posisi b selevel/satu tingkat di atas a dan berbagi
     * minimal 2 skill. Bobot `biaya` = jumlah skill baru yang harus dipelajari (dipakai Dijkstra).
     */
    public function computeTransitions(): void
    {
        $this->neo->run('MATCH (:Pekerjaan)-[r:TRANSISI_KE]->(:Pekerjaan) DELETE r');
        $this->neo->run(<<<'CYPHER'
MATCH (a:Pekerjaan), (b:Pekerjaan)
WHERE a <> b AND b.level_num >= a.level_num AND b.level_num - a.level_num <= 1
MATCH (a)-[:BUTUH_SKILL]->(s:Skill)<-[:BUTUH_SKILL]-(b)
WITH a, b, collect(s.nama) AS sama
WHERE size(sama) >= 2
OPTIONAL MATCH (b)-[:BUTUH_SKILL]->(sb:Skill)
WHERE NOT (a)-[:BUTUH_SKILL]->(sb)
WITH a, b, sama, collect(sb.nama) AS baru
MERGE (a)-[t:TRANSISI_KE]->(b)
SET t.skill_sama = sama, t.skill_baru = baru, t.biaya = size(baru) + 1
```

## 4. Kueri bisnis Q1–Q8

Semua kueri ada di `app/Services/Graph/GraphQueries.php` dan memakai parameter (`$talenta`, `$pekerjaan`, …). Parameter ini mencegah *Cypher injection* dan memungkinkan Neo4j menyimpan rencana eksekusi.

### Q1 — Rekomendasi lowongan + skor kecocokan

**Pemilik:** Derryell J. E. Pandiangan · **Halaman:** Pencari Kerja → Rekomendasi (`/pencari-kerja/rekomendasi`); juga dashboard & detail lowongan

**Penalaran.** Untuk satu talenta, telusuri setiap lowongan aktif milik perusahaan terverifikasi, lalu bandingkan relasi `MEMBUTUHKAN` lowongan dengan `MEMILIKI_SKILL` talenta pada node Skill yang sama.

- Bobot skill wajib = 2, skill opsional = 1.
- Capaian per skill: 1 jika `level ≥ level_min`; `level / level_min` jika di bawah (kredit parsial); 0 jika tidak dimiliki.
- **Skor = Σ(bobot × capaian) / Σ bobot × 100%**. Urutan: skor, lalu lowongan sekota (`TINGGAL_DI` = `BERLOKASI_DI`), lalu gaji tertinggi.
- Skill yang kurang dikembalikan beserta level yang dibutuhkan vs dimiliki → menjadi masukan Q2.

```cypher
// Q1: Rekomendasi lowongan dengan skor kecocokan untuk satu talenta
MATCH (t:Talenta {id: $talenta})
MATCH (l:Lowongan {status: 'open'})-[:DIBUKA_OLEH]->(p:Perusahaan {terverifikasi: true})
WHERE l.batas_lamaran >= $hari_ini AND ($lowongan IS NULL OR l.id = $lowongan)
MATCH (l)-[m:MEMBUTUHKAN]->(s:Skill)
OPTIONAL MATCH (t)-[h:MEMILIKI_SKILL]->(s)
WITH t, l, p, s, m, h,
     CASE WHEN m.wajib THEN 2.0 ELSE 1.0 END AS bobot,
     CASE WHEN h IS NULL THEN 0.0
          WHEN h.level >= m.level_min THEN 1.0
          ELSE toFloat(h.level) / m.level_min END AS capaian
WITH t, l, p,
     sum(bobot * capaian) AS nilai, sum(bobot) AS total,
     collect(CASE WHEN capaian = 1.0 THEN s.nama END) AS skill_cocok,
     collect(CASE WHEN capaian < 1.0 THEN {nama: s.nama, wajib: m.wajib, butuh: m.level_min, punya: coalesce(h.level, 0)} END) AS skill_kurang
OPTIONAL MATCH (l)-[:BERLOKASI_DI]->(k:Kota)
OPTIONAL MATCH (t)-[:TINGGAL_DI]->(kt:Kota)
RETURN l.id AS id, l.judul AS judul, l.slug AS slug, p.nama AS perusahaan, k.nama AS kota,
       l.gaji_min AS gaji_min, l.gaji_max AS gaji_max,
       toInteger(round(100 * nilai / total)) AS skor,
       skill_cocok, skill_kurang, k = kt AS satu_kota
ORDER BY skor DESC, satu_kota DESC, l.gaji_max DESC
LIMIT $batas
```

### Q2 — Skill gap + kursus termurah + sertifikasi

**Pemilik:** Derryell J. E. Pandiangan · **Halaman:** Pencari Kerja → Skill Gap & Kursus (`/pencari-kerja/skill-gap`)

**Penalaran.** Bandingkan skill talenta dengan `BUTUH_SKILL` pekerjaan target. Skill dianggap *gap* bila levelnya di bawah `level_target` pekerjaan (entry 2, junior 3, mid 3, senior 4, lead 4).

- Untuk tiap gap, cari `(:Kursus)-[:MENGAJARKAN]->(skill)` dengan `level_hasil` > level sekarang, ambil yang **termurah** (rating sebagai pemecah seri).
- Sertifikasi yang `MEMVALIDASI` skill tersebut ditampilkan sebagai bukti kompetensi.
- Penalaran rantai prasyarat: `(pre)-[:PRASYARAT_DARI]->(skill)` yang belum dimiliki talenta ditampilkan sebagai *pelajari dulu*.
- Skill essential diurutkan lebih dulu daripada optional.

```cypher
// Q2: Skill yang kurang untuk pekerjaan target + kursus termurah + sertifikasi terkait
MATCH (t:Talenta {id: $talenta}), (j:Pekerjaan {id: $pekerjaan})
MATCH (j)-[b:BUTUH_SKILL]->(s:Skill)
OPTIONAL MATCH (t)-[h:MEMILIKI_SKILL]->(s)
WITH t, j, s, b, coalesce(h.level, 0) AS level_sekarang
WHERE level_sekarang < j.level_target
OPTIONAL MATCH (k:Kursus)-[a:MENGAJARKAN]->(s)
WHERE a.level_hasil > level_sekarang
WITH j, s, b, level_sekarang, k, a
ORDER BY k.harga ASC, k.rating DESC
WITH j, s, b, level_sekarang, collect({nama: k.nama, penyedia: k.penyedia, harga: k.harga,
     rating: k.rating, tipe: k.tipe, level_hasil: a.level_hasil})[0] AS kursus
OPTIONAL MATCH (c:Sertifikasi)-[:MEMVALIDASI]->(s)
OPTIONAL MATCH (pre:Skill)-[:PRASYARAT_DARI]->(s)
WHERE NOT EXISTS { MATCH (:Talenta {id: $talenta})-[:MEMILIKI_SKILL]->(pre) }
RETURN s.nama AS skill, b.tipe AS jenis, b.sumber AS sumber, level_sekarang, j.level_target AS level_target,
       CASE WHEN kursus.nama IS NULL THEN null ELSE kursus END AS kursus,
       collect(DISTINCT c.nama + ' (' + c.penerbit + ')') AS sertifikasi,
       collect(DISTINCT pre.nama) AS prasyarat_belum
ORDER BY CASE b.tipe WHEN 'essential' THEN 0 ELSE 1 END, level_sekarang, skill
```

### Q3 — Skill paling dicari per industri

**Pemilik:** Achmad Najwa Ma'ruf · **Halaman:** Admin → Dashboard Pasar Kerja (`/admin/pasar-kerja`)

**Penalaran.** Pola jalur 4 langkah `Industri ← Perusahaan ← Lowongan → Skill` dihitung per industri.

- Hitung jumlah lowongan (non-draf) yang membutuhkan skill, dan berapa kali skill itu **wajib**.
- Ambil 5 teratas per industri dengan `collect(...)[0..5]`; dapat difilter satu industri.

```cypher
// Q3: 5 skill paling dicari di setiap industri (berdasarkan lowongan yang pernah dibuka)
MATCH (i:Industri)<-[:BERGERAK_DI]-(:Perusahaan)<-[:DIBUKA_OLEH]-(l:Lowongan)-[m:MEMBUTUHKAN]->(s:Skill)
WHERE l.status <> 'draft' AND ($industri IS NULL OR i.id = $industri)
WITH i, s, count(DISTINCT l) AS jumlah_lowongan, sum(CASE WHEN m.wajib THEN 1 ELSE 0 END) AS sebagai_wajib
ORDER BY i.nama, jumlah_lowongan DESC, sebagai_wajib DESC
WITH i, collect({skill: s.nama, kategori: s.kategori, lowongan: jumlah_lowongan, wajib: sebagai_wajib})[0..5] AS top_skill
RETURN i.nama AS industri, i.sektor AS sektor, top_skill
ORDER BY industri
```

### Q4 — Skill paling langka

**Pemilik:** Achmad Najwa Ma'ruf · **Halaman:** Admin → Dashboard Pasar Kerja

**Penalaran.** Kelangkaan = permintaan dibanding pasokan.

- Permintaan = jumlah lowongan aktif yang membutuhkan skill; dihitung juga rata-rata `level_min`.
- Pasokan = jumlah talenta dengan `MEMILIKI_SKILL.level ≥` rata-rata level yang diminta.
- **Rasio kelangkaan = permintaan / (pasokan + 1)** (+1 mencegah pembagian nol). Rasio tinggi = skill yang paling layak dipelajari / dicari HR.

```cypher
// Q4: Skill paling langka = permintaan (lowongan aktif) dibanding pasokan (talenta yang memenuhi level)
// permintaan_global = persentil permintaan dunia dari O*NET (0–100) sebagai pembanding permintaan lokal
MATCH (l:Lowongan {status: 'open'})-[m:MEMBUTUHKAN]->(s:Skill)
WITH s, count(DISTINCT l) AS permintaan, avg(m.level_min) AS level_rata
OPTIONAL MATCH (t:Talenta)-[h:MEMILIKI_SKILL]->(s)
WHERE h.level >= level_rata
WITH s, permintaan, level_rata, count(DISTINCT t) AS pasokan
RETURN s.nama AS skill, s.kategori AS kategori, permintaan, pasokan,
       round(level_rata, 1) AS level_rata, s.permintaan_global AS permintaan_global,
       round(toFloat(permintaan) / (pasokan + 1), 2) AS rasio_kelangkaan
ORDER BY rasio_kelangkaan DESC, permintaan DESC
LIMIT $batas
```

### Q5 — Jalur karier tercepat (Dijkstra)

**Pemilik:** Bima Novrifa Ananditya · **Halaman:** Pencari Kerja → Jalur Karier (`/pencari-kerja/jalur-karier`)

**Penalaran.** Graph `Pekerjaan -[:TRANSISI_KE {biaya}]-> Pekerjaan` (hasil penalaran B1) dipakai sebagai graph berbobot; jalur terpendek = urutan perpindahan posisi dengan **jumlah skill baru paling sedikit**.

- **GDS**: proyeksi `jc_karier` lalu `gds.shortestPath.dijkstra.stream` dengan `relationshipWeightProperty: 'biaya'`.
- **Tanpa GDS**: enumerasi jalur `[:TRANSISI_KE*1..6]`, jumlahkan biaya dengan `reduce`, ambil terkecil. Hasil sama karena graph kecil (21 pekerjaan, ~63 transisi).
- Setiap langkah menampilkan skill baru yang harus dipelajari; pengguna lalu dapat membuka Q2 untuk kursusnya.

```cypher
// Q5 (GDS): Jalur karier tercepat dengan Dijkstra; bobot = jumlah skill baru yang harus dipelajari
// Langkah 1 — proyeksi graph (dijalankan terpisah)
// CALL gds.graph.project('jc_karier', 'Pekerjaan', {TRANSISI_KE: {properties: 'biaya'}})
MATCH (asal:Pekerjaan {id: $asal}), (tujuan:Pekerjaan {id: $tujuan})
CALL gds.shortestPath.dijkstra.stream('jc_karier', {
  sourceNode: asal, targetNode: tujuan, relationshipWeightProperty: 'biaya'
})
YIELD totalCost, nodeIds, costs
WITH totalCost, [n IN nodeIds | gds.util.asNode(n)] AS jalur
UNWIND range(0, size(jalur) - 2) AS i
MATCH (a:Pekerjaan {id: jalur[i].id})-[r:TRANSISI_KE]->(b:Pekerjaan {id: jalur[i + 1].id})
RETURN totalCost AS total_biaya,
       collect({dari: a.nama, ke: b.nama, level: b.level_karier, skill_baru: r.skill_baru, biaya: r.biaya}) AS langkah
```

```cypher
// Q5 (Cypher tanpa GDS): cari semua jalur TRANSISI_KE, ambil total biaya terkecil
MATCH (asal:Pekerjaan {id: $asal}), (tujuan:Pekerjaan {id: $tujuan})
MATCH p = (asal)-[:TRANSISI_KE*1..6]->(tujuan)
WITH p, reduce(total = 0, r IN relationships(p) | total + r.biaya) AS total_biaya
ORDER BY total_biaya ASC, length(p) ASC
LIMIT 1
RETURN total_biaya,
       [r IN relationships(p) | {dari: startNode(r).nama, ke: endNode(r).nama, level: endNode(r).level_karier,
                                 skill_baru: r.skill_baru, biaya: r.biaya}] AS langkah
```

### Q6 — Kota paling kekurangan talenta

**Pemilik:** Bima Novrifa Ananditya · **Halaman:** Admin → Dashboard Pasar Kerja (filter skill)

**Penalaran.** Per kota, bandingkan lowongan aktif (`BERLOKASI_DI`) yang membutuhkan skill dengan talenta yang `TINGGAL_DI` kota itu dan menguasai skill tersebut minimal level 3.

- **Kekurangan = permintaan − pasokan**; nilai positif besar = peluang perekrutan jarak jauh / pelatihan daerah.
- Parameter `$skill` opsional: kosong = semua skill.

```cypher
// Q6: Kota dengan kekurangan talenta terbesar untuk suatu skill
// permintaan = lowongan aktif di kota itu yang membutuhkan skill; pasokan = talenta di kota itu dengan level >= 3
MATCH (s:Skill)<-[:MEMBUTUHKAN]-(l:Lowongan {status: 'open'})-[:BERLOKASI_DI]->(k:Kota)
WHERE $skill IS NULL OR s.id = $skill
WITH k, count(DISTINCT l) AS permintaan, collect(DISTINCT s) AS skills
OPTIONAL MATCH (k)<-[:TINGGAL_DI]-(t:Talenta)-[h:MEMILIKI_SKILL]->(s2:Skill)
WHERE s2 IN skills AND h.level >= 3
WITH k, permintaan, count(DISTINCT t) AS pasokan
RETURN k.nama AS kota, k.provinsi AS provinsi, k.pulau AS pulau, permintaan, pasokan,
       permintaan - pasokan AS kekurangan
ORDER BY kekurangan DESC, permintaan DESC
LIMIT $batas
```

### Q7 — Skill paling strategis (PageRank)

**Pemilik:** Nabil Jamal Sungkar · **Halaman:** Admin → Dashboard Pasar Kerja

**Penalaran.** Skill strategis bukan hanya yang sering diminta, tetapi juga yang menjadi **fondasi** skill lain.

- **GDS**: proyeksi `jc_skill` (Lowongan/Pekerjaan → Skill, dan prasyarat dibalik arah sehingga skill lanjutan "mengalirkan" skor ke prasyaratnya), lalu `gds.pageRank.stream` (damping 0,85, 30 iterasi).
- **Tanpa GDS**: pendekatan skor = lowongan langsung + 0,5 × lowongan yang membutuhkan skill turunannya (1–2 langkah `PRASYARAT_DARI`).
- Kolom *membuka skill* menunjukkan skill lanjutan yang terbuka setelah menguasainya.

```cypher
// Q7 (GDS): PageRank pada graph Lowongan/Pekerjaan → Skill → prasyaratnya.
// Skill yang dibutuhkan banyak lowongan DAN menjadi fondasi skill lain mendapat skor tinggi.
// Langkah 1 — proyeksi graph (dijalankan terpisah)
// CALL gds.graph.project('jc_skill', ['Skill', 'Lowongan', 'Pekerjaan'], {
//   MEMBUTUHKAN: {orientation: 'NATURAL'}, BUTUH_SKILL: {orientation: 'NATURAL'},
//   PRASYARAT_DARI: {orientation: 'REVERSE'} })
CALL gds.pageRank.stream('jc_skill', {maxIterations: 30, dampingFactor: 0.85})
YIELD nodeId, score
WITH gds.util.asNode(nodeId) AS n, score
WHERE n:Skill
OPTIONAL MATCH (l:Lowongan)-[:MEMBUTUHKAN]->(n)
WITH n, score, count(DISTINCT l) AS lowongan
OPTIONAL MATCH (n)-[:PRASYARAT_DARI]->(lanjut:Skill)
RETURN n.nama AS skill, n.kategori AS kategori, round(score, 3) AS skor, lowongan,
       collect(lanjut.nama) AS membuka_skill
ORDER BY skor DESC
LIMIT $batas
```

```cypher
// Q7 (Cypher tanpa GDS): pendekatan skor strategis
// skor = lowongan yang membutuhkan skill + 0,5 × lowongan yang membutuhkan skill turunannya (1–2 langkah prasyarat)
MATCH (n:Skill)
OPTIONAL MATCH (l:Lowongan)-[:MEMBUTUHKAN]->(n)
WITH n, count(DISTINCT l) AS lowongan
OPTIONAL MATCH (n)-[:PRASYARAT_DARI*1..2]->(lanjut:Skill)<-[:MEMBUTUHKAN]-(l2:Lowongan)
WITH n, lowongan, count(DISTINCT l2) AS lowongan_turunan
OPTIONAL MATCH (n)-[:PRASYARAT_DARI]->(next:Skill)
RETURN n.nama AS skill, n.kategori AS kategori, round(lowongan + 0.5 * lowongan_turunan, 1) AS skor, lowongan,
       collect(next.nama) AS membuka_skill
ORDER BY skor DESC
LIMIT $batas
```

### Q8 — Pekerjaan alternatif paling mirip (Node Similarity)

**Pemilik:** Nabil Jamal Sungkar · **Halaman:** Pencari Kerja → Pekerjaan Mirip (`/pencari-kerja/pekerjaan-mirip`)

**Penalaran.** Dua pekerjaan mirip jika membutuhkan himpunan skill yang tumpang tindih — berguna bagi talenta yang ingin berpindah bidang dengan modal skill yang ada.

- **GDS**: proyeksi bipartit `jc_mirip` (Pekerjaan–Skill) lalu `gds.nodeSimilarity.stream` (Jaccard, topK 20).
- **Tanpa GDS**: Jaccard manual = |skill sama| / (|A| + |B| − |skill sama|).
- Skill yang sama ditampilkan agar alasan kemiripan dapat dijelaskan (explainable).

```cypher
// Q8 (GDS): Node Similarity (Jaccard) antar-Pekerjaan berdasarkan skill yang dibutuhkan
// Langkah 1 — proyeksi graph (dijalankan terpisah)
// CALL gds.graph.project('jc_mirip', ['Pekerjaan', 'Skill'], 'BUTUH_SKILL')
CALL gds.nodeSimilarity.stream('jc_mirip', {topK: 20, similarityCutoff: 0.05})
YIELD node1, node2, similarity
WITH gds.util.asNode(node1) AS a, gds.util.asNode(node2) AS b, similarity
WHERE a.id = $pekerjaan
OPTIONAL MATCH (a)-[:BUTUH_SKILL]->(s:Skill)<-[:BUTUH_SKILL]-(b)
RETURN b.id AS id, b.nama AS pekerjaan, b.level_karier AS level, round(similarity, 3) AS kemiripan,
       collect(s.nama) AS skill_sama
ORDER BY kemiripan DESC
LIMIT 5
```

```cypher
// Q8 (Cypher tanpa GDS): kemiripan Jaccard = |skill sama| / |gabungan skill|
MATCH (a:Pekerjaan {id: $pekerjaan})-[:BUTUH_SKILL]->(s:Skill)<-[:BUTUH_SKILL]-(b:Pekerjaan)
WITH a, b, collect(s.nama) AS skill_sama
MATCH (a)-[:BUTUH_SKILL]->(sa:Skill)
WITH a, b, skill_sama, count(sa) AS jumlah_a
MATCH (b)-[:BUTUH_SKILL]->(sb:Skill)
WITH b, skill_sama, jumlah_a, count(sb) AS jumlah_b
RETURN b.id AS id, b.nama AS pekerjaan, b.level_karier AS level,
       round(toFloat(size(skill_sama)) / (jumlah_a + jumlah_b - size(skill_sama)), 3) AS kemiripan,
       skill_sama
ORDER BY kemiripan DESC
LIMIT 5
```


## 4a. Rekomendasi kandidat untuk perusahaan (kebalikan Q1)

Halaman **Perusahaan → Lowongan → Kandidat terbaik** (`/perusahaan/lowongan/{slug}/kandidat`). Untuk satu lowongan, semua talenta diberi skor dengan rumus yang sama seperti Q1. Urutannya: skor tertinggi, lalu jumlah skill wajib yang belum terpenuhi (paling sedikit didahulukan), lalu talenta sekota, lalu pengalaman. Yang ditampilkan hanya nama, kota, pengalaman, dan skill; kontak talenta tidak dibuka. Perusahaan hanya bisa membuka halaman ini untuk lowongannya sendiri (policy).

```cypher
// Rekomendasi kandidat: talenta paling cocok untuk satu lowongan (rumus skor sama dengan Q1)
MATCH (l:Lowongan {id: $lowongan})-[m:MEMBUTUHKAN]->(s:Skill)
MATCH (t:Talenta)
OPTIONAL MATCH (t)-[h:MEMILIKI_SKILL]->(s)
WITH l, t, s, m, h,
     CASE WHEN m.wajib THEN 2.0 ELSE 1.0 END AS bobot,
     CASE WHEN h IS NULL THEN 0.0
          WHEN h.level >= m.level_min THEN 1.0
          ELSE toFloat(h.level) / m.level_min END AS capaian
WITH l, t, sum(bobot * capaian) AS nilai, sum(bobot) AS total,
     sum(CASE WHEN m.wajib AND capaian < 1.0 THEN 1 ELSE 0 END) AS wajib_kurang,
     collect(CASE WHEN capaian = 1.0 THEN s.nama END) AS skill_cocok,
     collect(CASE WHEN capaian < 1.0 AND m.wajib THEN s.nama END) AS skill_wajib_kurang
WHERE nilai > 0
OPTIONAL MATCH (t)-[:TINGGAL_DI]->(kt:Kota)
OPTIONAL MATCH (l)-[:BERLOKASI_DI]->(kl:Kota)
OPTIONAL MATCH (t)-[ml:MELAMAR]->(l)
RETURN t.id AS id, t.nama AS nama, t.tipe AS tipe, t.pengalaman_tahun AS pengalaman, kt.nama AS kota,
       toInteger(round(100 * nilai / total)) AS skor, wajib_kurang, skill_cocok, skill_wajib_kurang,
       kt = kl AS satu_kota, ml.status AS status_lamaran
ORDER BY skor DESC, wajib_kurang ASC, satu_kota DESC, pengalaman DESC
LIMIT $batas
```

## 5. B10 — Graph explorer (Bima Novrifa Ananditya)

Halaman **Admin → Graph Explorer** (`/admin/graph-explorer`) berisi:

- **Statistik graph**: jumlah node per label dan jumlah relasi per tipe.
- **Preset kueri**:
  - ego-graph talenta,
  - pekerjaan beserta skill, kursus, dan sertifikasinya,
  - jaringan transisi karier,
  - pohon prasyarat skill,
  - perusahaan beserta lowongan dan pelamarnya.
- **Visualisasi interaktif** dengan vis-network: warna per label, bisa di-*zoom* dan digeser. Kueri Cypher ditampilkan di sebelahnya.
- **Tombol "Sinkronkan ulang"**: menjalankan sinkron penuh dari antarmuka web, setara dengan `php artisan graph:sync`.

Kueri explorer hanya mengembalikan skalar dan map (`elementId`, label, nama), tidak mengembalikan objek node. Dengan begitu formatnya sama di Query API v2 maupun endpoint transaksi lama.

## 6. Cara menjalankan

```bash
# 1. Neo4j 5 (Desktop / Docker / AuraDB). Contoh Docker, dengan plugin GDS opsional:
docker run -d --name neo4j -p 7474:7474 -p 7687:7687 \
  -e NEO4J_AUTH=neo4j/jobconnect123 -e NEO4J_PLUGINS='["graph-data-science"]' neo4j:5

# 2. Atur .env Laravel
NEO4J_URL=http://127.0.0.1:7474
NEO4J_DATABASE=neo4j
NEO4J_USERNAME=neo4j
NEO4J_PASSWORD=jobconnect123
NEO4J_SYNC_ON_CHANGE=true

# 3. Isi graph dari MySQL
php artisan migrate:fresh --seed
php artisan graph:sync && php artisan graph:sync --stats
```

Akun demo Modul B: `najwa@mail.test` / `Password123`. Profil ini adalah Data Analyst yang sengaja **belum** memiliki Power BI dan Tableau, sehingga Q1 dan Q2 memunculkan skill gap. Gunakan juga `admin@jobconnect.test` untuk dashboard pasar kerja (Q3, Q4, Q6, Q7) dan graph explorer.
