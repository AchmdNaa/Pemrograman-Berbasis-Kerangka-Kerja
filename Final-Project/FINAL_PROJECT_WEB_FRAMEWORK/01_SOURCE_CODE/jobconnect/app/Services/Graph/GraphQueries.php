<?php

namespace App\Services\Graph;

/**
 * Kueri bisnis Modul B (Q1–Q8). Setiap method mengembalikan:
 *   ['cypher' => string (yang benar-benar dijalankan), 'engine' => 'GDS'|'Cypher', 'rows' => array, 'graph' => ['nodes'=>[], 'edges'=>[]]]
 * Kueri Cypher ditampilkan di halaman agar setiap anggota bisa menunjukkan & mengubahnya saat demo.
 *
 * Pemilik kueri (PRD): Q1–Q2 Derryell · Q3–Q4 Achmad Najwa · Q5–Q6 Bima · Q7–Q8 Nabil
 */
class GraphQueries
{
    /**
     * Jalankan versi GDS bila plugin terpasang. Jika proyeksi/algoritma gagal (mis. versi GDS tidak
     * cocok), kembalikan null agar pemanggil memakai versi Cypher biasa — halaman tidak pernah error.
     */
    private function viaGds(string $graph, string $projection, string $cypher, array $params): ?array
    {
        if (! $this->neo->hasGds()) {
            return null;
        }
        try {
            $this->neo->run("CALL gds.graph.drop('{$graph}', false) YIELD graphName RETURN graphName");
            $this->neo->run($projection);

            return $this->neo->run($cypher, $params);
        } catch (GraphQueryException $e) {
            \Illuminate\Support\Facades\Log::warning("GDS gagal untuk {$graph}, memakai Cypher biasa: " . $e->getMessage());

            return null;
        }
    }

    public function __construct(private Neo4jClient $neo)
    {
    }

    // =========================================================== Q1 — Rekomendasi lowongan (B2)

    public const Q1 = <<<'CYPHER'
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
CYPHER;

    public function q1(int $talentaId, int $limit = 10, ?int $lowonganId = null): array
    {
        $rows = $this->neo->run(self::Q1, ['talenta' => $talentaId, 'hari_ini' => today()->toDateString(), 'lowongan' => $lowonganId, 'batas' => $limit]);
        $graph = new GraphBuilder();
        $graph->node("T{$talentaId}", 'Talenta', 'Saya');
        foreach (array_slice($rows, 0, 5) as $r) {
            $graph->node("L{$r['id']}", 'Lowongan', $r['judul'] . "\n{$r['skor']}%");
            foreach ($r['skill_cocok'] as $s) {
                $graph->node("S:{$s}", 'Skill', $s)->edge("T{$talentaId}", "S:{$s}", 'MEMILIKI_SKILL')->edge("L{$r['id']}", "S:{$s}", 'MEMBUTUHKAN');
            }
            foreach ($r['skill_kurang'] as $s) {
                $graph->node("S:{$s['nama']}", 'SkillKurang', $s['nama'])->edge("L{$r['id']}", "S:{$s['nama']}", 'MEMBUTUHKAN', true);
            }
        }

        return ['cypher' => self::Q1, 'engine' => 'Cypher', 'rows' => $rows, 'graph' => $graph->toArray()];
    }

    // =========================================================== Rekomendasi kandidat (kebalikan Q1)

    public const KANDIDAT = <<<'CYPHER'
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
CYPHER;

    public function candidates(int $lowonganId, int $limit = 10): array
    {
        $rows = $this->neo->run(self::KANDIDAT, ['lowongan' => $lowonganId, 'batas' => $limit]);
        $graph = new GraphBuilder();
        $graph->node("L{$lowonganId}", 'Lowongan', 'Lowongan ini');
        foreach (array_slice($rows, 0, 6) as $r) {
            $graph->node("T{$r['id']}", 'Talenta', $r['nama'] . "\n{$r['skor']}%")->edge("T{$r['id']}", "L{$lowonganId}", "{$r['skor']}%");
        }

        return ['cypher' => self::KANDIDAT, 'engine' => 'Cypher', 'rows' => $rows, 'graph' => $graph->toArray()];
    }

    // =========================================================== Q2 — Skill gap + kursus termurah (B3)

    public const Q2 = <<<'CYPHER'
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
CYPHER;

    public function q2(int $talentaId, int $pekerjaanId): array
    {
        $rows = $this->neo->run(self::Q2, ['talenta' => $talentaId, 'pekerjaan' => $pekerjaanId]);
        $graph = new GraphBuilder();
        $graph->node("T{$talentaId}", 'Talenta', 'Saya')->node("J{$pekerjaanId}", 'Pekerjaan', 'Target');
        foreach ($rows as $r) {
            $graph->node("S:{$r['skill']}", 'SkillKurang', "{$r['skill']}\n{$r['level_sekarang']}→{$r['level_target']}")
                ->edge("J{$pekerjaanId}", "S:{$r['skill']}", 'BUTUH_SKILL', $r['jenis'] === 'optional');
            if ($r['kursus']) {
                $k = $r['kursus'];
                $graph->node("K:{$k['nama']}", 'Kursus', $k['nama'] . "\n" . ($k['harga'] ? rupiah($k['harga']) : 'Gratis'))
                    ->edge("K:{$k['nama']}", "S:{$r['skill']}", 'MENGAJARKAN');
            }
        }

        return ['cypher' => self::Q2, 'engine' => 'Cypher', 'rows' => $rows, 'graph' => $graph->toArray()];
    }

    // =========================================================== Q3 — Skill paling dicari per industri (B4)

    public const Q3 = <<<'CYPHER'
// Q3: 5 skill paling dicari di setiap industri (berdasarkan lowongan yang pernah dibuka)
MATCH (i:Industri)<-[:BERGERAK_DI]-(:Perusahaan)<-[:DIBUKA_OLEH]-(l:Lowongan)-[m:MEMBUTUHKAN]->(s:Skill)
WHERE l.status <> 'draft' AND ($industri IS NULL OR i.id = $industri)
WITH i, s, count(DISTINCT l) AS jumlah_lowongan, sum(CASE WHEN m.wajib THEN 1 ELSE 0 END) AS sebagai_wajib
ORDER BY i.nama, jumlah_lowongan DESC, sebagai_wajib DESC
WITH i, collect({skill: s.nama, kategori: s.kategori, lowongan: jumlah_lowongan, wajib: sebagai_wajib})[0..5] AS top_skill
RETURN i.nama AS industri, i.sektor AS sektor, top_skill
ORDER BY industri
CYPHER;

    public function q3(?int $industriId = null): array
    {
        $rows = $this->neo->run(self::Q3, ['industri' => $industriId]);
        $graph = new GraphBuilder();
        foreach ($rows as $r) {
            $graph->node("I:{$r['industri']}", 'Industri', $r['industri']);
            foreach (array_slice($r['top_skill'], 0, 3) as $s) {
                $graph->node("S:{$s['skill']}", 'Skill', $s['skill'])->edge("I:{$r['industri']}", "S:{$s['skill']}", "{$s['lowongan']} lowongan");
            }
        }

        return ['cypher' => self::Q3, 'engine' => 'Cypher', 'rows' => $rows, 'graph' => $graph->toArray()];
    }

    // =========================================================== Q4 — Skill paling langka (B5)

    public const Q4 = <<<'CYPHER'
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
CYPHER;

    public function q4(int $limit = 10): array
    {
        return ['cypher' => self::Q4, 'engine' => 'Cypher', 'rows' => $this->neo->run(self::Q4, ['batas' => $limit]), 'graph' => null];
    }

    // =========================================================== Q5 — Jalur karier tercepat / Dijkstra (B6)

    public const Q5_GDS = <<<'CYPHER'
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
CYPHER;

    public const Q5_CYPHER = <<<'CYPHER'
// Q5 (Cypher tanpa GDS): cari semua jalur TRANSISI_KE, ambil total biaya terkecil
MATCH (asal:Pekerjaan {id: $asal}), (tujuan:Pekerjaan {id: $tujuan})
MATCH p = (asal)-[:TRANSISI_KE*1..6]->(tujuan)
WITH p, reduce(total = 0, r IN relationships(p) | total + r.biaya) AS total_biaya
ORDER BY total_biaya ASC, length(p) ASC
LIMIT 1
RETURN total_biaya,
       [r IN relationships(p) | {dari: startNode(r).nama, ke: endNode(r).nama, level: endNode(r).level_karier,
                                 skill_baru: r.skill_baru, biaya: r.biaya}] AS langkah
CYPHER;

    public function q5(int $asal, int $tujuan): array
    {
        $params = ['asal' => $asal, 'tujuan' => $tujuan];
        $rows = $this->viaGds('jc_karier', "CALL gds.graph.project('jc_karier', 'Pekerjaan', {TRANSISI_KE: {properties: 'biaya'}}) YIELD graphName RETURN graphName", self::Q5_GDS, $params);
        if ($rows !== null) {
            $cypher = self::Q5_GDS;
            $engine = 'GDS';
        } else {
            $rows = $this->neo->run(self::Q5_CYPHER, $params);
            $cypher = self::Q5_CYPHER;
            $engine = 'Cypher';
        }
        $graph = new GraphBuilder();
        foreach ($rows[0]['langkah'] ?? [] as $i => $s) {
            $graph->node("J:{$s['dari']}", $i === 0 ? 'Asal' : 'Pekerjaan', $s['dari'])->node("J:{$s['ke']}", 'Pekerjaan', $s['ke'])
                ->edge("J:{$s['dari']}", "J:{$s['ke']}", "+{$s['biaya']}");
            foreach ($s['skill_baru'] as $sk) {
                $graph->node("S:{$sk}", 'SkillKurang', $sk)->edge("J:{$s['ke']}", "S:{$sk}", 'BUTUH_SKILL', true);
            }
        }

        return ['cypher' => $cypher, 'engine' => $engine, 'rows' => $rows, 'graph' => $graph->toArray()];
    }

    // =========================================================== Q6 — Pelatihan skill pembuka lowongan (B7)

    public const Q6 = <<<'CYPHER'
// Q6: Pelatihan skill apa yang paling banyak "membuka" lowongan yang belum punya kandidat siap?
MATCH (l:Lowongan {status: 'open'})-[:DIBUKA_OLEH]->(:Perusahaan {terverifikasi: true})
MATCH (l)-[:BERLOKASI_DI]->(k:Kota)
MATCH (l)-[m:MEMBUTUHKAN {wajib: true}]->(s:Skill)
MATCH (t:Talenta)-[:TINGGAL_DI]->(kt:Kota)
WHERE t.gaji_harapan <= l.gaji_max AND (kt = k OR l.sistem_kerja = 'remote')
OPTIONAL MATCH (t)-[h:MEMILIKI_SKILL]->(s)
WITH l, t,
     collect(CASE WHEN h IS NULL OR h.level < m.level_min
                  THEN {id: s.id, butuh: m.level_min} END) AS kurang
// Simpan per lowongan: sudah ada yang siap? siapa yang tinggal kurang 1 skill wajib?
WITH l,
     count(CASE WHEN size(kurang) = 0 THEN 1 END) AS n_siap,
     collect(CASE WHEN size(kurang) = 1 THEN {t: t, gap: head(kurang)} END) AS hampir
WHERE n_siap = 0
UNWIND hampir AS c
WITH l, c.t AS t, c.gap AS gap
MATCH (s:Skill {id: gap.id})
WHERE $skill IS NULL OR s.id = $skill
// Hanya talenta yang seluruh prasyarat skill tersebut sudah dikuasai
OPTIONAL MATCH (pre:Skill)-[:PRASYARAT_DARI]->(s)
OPTIONAL MATCH (t)-[punya:MEMILIKI_SKILL]->(pre)
WITH l, t, s, gap, count(pre) AS n_pre, count(punya) AS n_punya
WHERE n_pre = n_punya
WITH s, max(gap.butuh) AS level_target,
     collect(DISTINCT l.judul + ' #' + toString(l.id)) AS lowongan_terbuka,
     collect(DISTINCT t.nama) AS peserta
OPTIONAL MATCH (kr:Kursus)-[a:MENGAJARKAN]->(s)
WHERE a.level_hasil >= level_target
WITH s, level_target, lowongan_terbuka, peserta, kr
ORDER BY kr.harga ASC, kr.rating DESC
WITH s, level_target, lowongan_terbuka, peserta, head(collect(kr)) AS kursus
RETURN s.nama AS skill, level_target,
       size(lowongan_terbuka) AS n_lowongan, lowongan_terbuka,
       size(peserta) AS n_peserta, peserta,
       kursus.nama AS kursus,
       kursus.harga * size(peserta) AS total_biaya,
       CASE WHEN kursus IS NULL              THEN 'Buat program pelatihan baru'
            WHEN size(lowongan_terbuka) >= 2 THEN 'Prioritaskan untuk didanai'
            ELSE 'Latih sesuai kebutuhan' END AS rekomendasi
ORDER BY n_lowongan DESC, total_biaya ASC
LIMIT $batas
CYPHER;

    public function q6(?int $skillId = null, int $limit = 10): array
    {
        return ['cypher' => self::Q6, 'engine' => 'Cypher', 'rows' => $this->neo->run(self::Q6, ['skill' => $skillId, 'batas' => $limit]), 'graph' => null];
    }

    // =========================================================== Q7 — Skill paling strategis / PageRank (B8)

    public const Q7_GDS = <<<'CYPHER'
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
CYPHER;

    public const Q7_CYPHER = <<<'CYPHER'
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
CYPHER;

    public function q7(int $limit = 10): array
    {
        $rows = $this->viaGds('jc_skill', "CALL gds.graph.project('jc_skill', ['Skill', 'Lowongan', 'Pekerjaan'], {MEMBUTUHKAN: {orientation: 'NATURAL'}, BUTUH_SKILL: {orientation: 'NATURAL'}, PRASYARAT_DARI: {orientation: 'REVERSE'}}) YIELD graphName RETURN graphName", self::Q7_GDS, ['batas' => $limit]);
        if ($rows !== null) {
            return ['cypher' => self::Q7_GDS, 'engine' => 'GDS', 'rows' => $rows, 'graph' => null];
        }

        return ['cypher' => self::Q7_CYPHER, 'engine' => 'Cypher', 'rows' => $this->neo->run(self::Q7_CYPHER, ['batas' => $limit]), 'graph' => null];
    }

    // =========================================================== Q8 — Rekomendasi pivot karier personal (B9)

    public const Q8 = <<<'CYPHER'
// Q8: Rekomendasi pivot karier personal berdasarkan skill dimiliki, rantai prasyarat, & lowongan aktif
MATCH (t:Talenta {id: $talenta})
MATCH (j:Pekerjaan)-[:BUTUH_SKILL]->(s:Skill)
OPTIONAL MATCH (t)-[h:MEMILIKI_SKILL]->(s)
OPTIONAL MATCH (t)-[hp:MEMILIKI_SKILL]->(pre:Skill)-[:PRASYARAT_DARI*1..2]->(s)
WHERE h IS NULL AND hp.level >= 2
WITH t, j, s, coalesce(h.level, 0) AS lvl, count(DISTINCT pre) > 0 AS punya_prasyarat
WITH j, count(s) AS total_skill,
     collect(CASE WHEN lvl >= j.level_target THEN s.nama END) AS skill_siap,
     collect(CASE WHEN (lvl > 0 AND lvl < j.level_target) OR (lvl = 0 AND punya_prasyarat) THEN s.nama END) AS skill_upskill,
     collect(CASE WHEN lvl = 0 AND NOT punya_prasyarat THEN s.nama END) AS skill_blocker
WHERE size(skill_siap) + size(skill_upskill) >= 3
MATCH (l:Lowongan {status: 'open'})-[:UNTUK_POSISI]->(j)
RETURN j.id AS id, j.nama AS pekerjaan, j.level_karier AS level,
       toInteger(round(100.0 * (size(skill_siap) + 0.5 * size(skill_upskill)) / total_skill)) AS skor_kesiapan,
       size(skill_siap) AS siap, size(skill_upskill) AS siap_upskill, size(skill_blocker) AS blocker,
       count(DISTINCT l) AS lowongan_aktif, toInteger(round(avg(l.gaji_max))) AS rata_gaji,
       CASE WHEN size(skill_blocker) = 0 AND size(skill_upskill) >= size(skill_siap) THEN 'Hidden Pivot'
            WHEN size(skill_blocker) = 0 THEN 'Siap Transisi'
            ELSE 'Perlu Fondasi' END AS kategori,
       skill_siap, skill_upskill, skill_blocker
ORDER BY blocker ASC, skor_kesiapan DESC, rata_gaji DESC
LIMIT $batas
CYPHER;

    public function q8(int $talentaId, int $limit = 7): array
    {
        $rows = $this->neo->run(self::Q8, ['talenta' => $talentaId, 'batas' => $limit]);
        $graph = new GraphBuilder();
        $graph->node("T{$talentaId}", 'Talenta', 'Saya');
        foreach (array_slice($rows, 0, 5) as $r) {
            $graph->node("J{$r['id']}", 'Pekerjaan', "{$r['pekerjaan']}\n{$r['skor_kesiapan']}%");
            foreach ($r['skill_siap'] as $s) {
                $graph->node("S:{$s}", 'Skill', $s)->edge("T{$talentaId}", "S:{$s}", 'MEMILIKI_SKILL')->edge("J{$r['id']}", "S:{$s}", 'BUTUH_SKILL');
            }
            foreach ($r['skill_upskill'] as $s) {
                $graph->node("S:{$s}", 'SkillKurang', $s)->edge("J{$r['id']}", "S:{$s}", 'siap upskill', true);
            }
            foreach ($r['skill_blocker'] as $s) {
                $graph->node("S:{$s}", 'SkillKurang', $s)->edge("J{$r['id']}", "S:{$s}", 'blocker', true);
            }
        }

        return ['cypher' => self::Q8, 'engine' => 'Cypher', 'rows' => $rows, 'graph' => $graph->toArray()];
    }

    // =========================================================== Graph explorer (B10)

    /** Kueri siap pakai untuk graph explorer: tiap baris = satu relasi (a)-[rel]->(b). */
    public static function explorerPresets(): array
    {
        $node = fn ($v) => "{id: elementId({$v}), label: [l IN labels({$v}) WHERE l IN \$utama][0], nama: coalesce({$v}.nama, {$v}.judul)}";

        return [
            'talenta' => ['judul' => 'Ego-graph talenta', 'param' => 'talenta', 'cypher' => <<<CYPHER
// Semua relasi keluar dari satu talenta + lowongan yang dilamar
MATCH (t:Talenta {id: \$id})-[r]->(x)
RETURN {$node('t')} AS a, type(r) AS rel, {$node('x')} AS b
UNION
MATCH (t:Talenta {id: \$id})-[:MELAMAR]->(l:Lowongan)-[r:DIBUKA_OLEH|UNTUK_POSISI]->(x)
RETURN {$node('l')} AS a, type(r) AS rel, {$node('x')} AS b
CYPHER],
            'pekerjaan' => ['judul' => 'Pekerjaan, skill, kursus & sertifikasi', 'param' => 'pekerjaan', 'cypher' => <<<CYPHER
// Skill yang dibutuhkan satu pekerjaan, beserta kursus dan sertifikasi yang terkait
MATCH (j:Pekerjaan {id: \$id})-[r:BUTUH_SKILL]->(s:Skill)
RETURN {$node('j')} AS a, r.tipe + ' · ' + coalesce(r.sumber, 'kurasi') AS rel, {$node('s')} AS b
UNION
MATCH (j:Pekerjaan {id: \$id})-[:BUTUH_SKILL]->(s:Skill)<-[r:MENGAJARKAN|MEMVALIDASI]-(x)
RETURN {$node('x')} AS a, type(r) AS rel, {$node('s')} AS b
CYPHER],
            'karier' => ['judul' => 'Jaringan transisi karier', 'param' => null, 'cypher' => <<<CYPHER
// Seluruh relasi TRANSISI_KE yang dihitung dari selisih skill antar-pekerjaan
MATCH (a:Pekerjaan)-[r:TRANSISI_KE]->(b:Pekerjaan)
RETURN {$node('a')} AS a, 'TRANSISI_KE (+' + toString(r.biaya) + ')' AS rel, {$node('b')} AS b
CYPHER],
            'prasyarat' => ['judul' => 'Pohon prasyarat skill', 'param' => null, 'cypher' => <<<CYPHER
// Skill prasyarat → skill lanjutan; label = sumber relasi (kurasi / O*NET) + dukungan ko-okurensi
MATCH (a:Skill)-[r:PRASYARAT_DARI]->(b:Skill)
RETURN {$node('a')} AS a, coalesce(r.sumber, 'kurasi') + CASE WHEN r.dukungan IS NULL THEN '' ELSE ' ' + toString(r.dukungan) END AS rel, {$node('b')} AS b
CYPHER],
            'perusahaan' => ['judul' => 'Perusahaan, lowongan & pelamar', 'param' => 'perusahaan', 'cypher' => <<<CYPHER
// Lowongan satu perusahaan, industri, dan talenta yang melamar
MATCH (p:Perusahaan {id: \$id})-[r:BERGERAK_DI|BERLOKASI_DI]->(x)
RETURN {$node('p')} AS a, type(r) AS rel, {$node('x')} AS b
UNION
MATCH (l:Lowongan)-[r:DIBUKA_OLEH]->(p:Perusahaan {id: \$id})
RETURN {$node('l')} AS a, type(r) AS rel, {$node('p')} AS b
UNION
MATCH (t:Talenta)-[r:MELAMAR]->(l:Lowongan)-[:DIBUKA_OLEH]->(p:Perusahaan {id: \$id})
RETURN {$node('t')} AS a, 'MELAMAR (' + r.status + ')' AS rel, {$node('l')} AS b
CYPHER],
        ];
    }

    public const MAIN_LABELS = ['Talenta', 'Perusahaan', 'Industri', 'Kota', 'Pendidikan', 'Pekerjaan', 'Lowongan', 'Skill', 'Kursus', 'Sertifikasi'];

    public function explore(string $preset, ?int $id): array
    {
        $p = self::explorerPresets()[$preset] ?? abort(404);
        $rows = $this->neo->run($p['cypher'], ['id' => $id, 'utama' => self::MAIN_LABELS]);
        $graph = new GraphBuilder();
        foreach (array_slice($rows, 0, 400) as $r) {
            $graph->node($r['a']['id'], $r['a']['label'], $r['a']['nama'])->node($r['b']['id'], $r['b']['label'], $r['b']['nama'])
                ->edge($r['a']['id'], $r['b']['id'], $r['rel']);
        }

        return ['cypher' => $p['cypher'], 'engine' => 'Cypher', 'rows' => $rows, 'graph' => $graph->toArray()];
    }
}
