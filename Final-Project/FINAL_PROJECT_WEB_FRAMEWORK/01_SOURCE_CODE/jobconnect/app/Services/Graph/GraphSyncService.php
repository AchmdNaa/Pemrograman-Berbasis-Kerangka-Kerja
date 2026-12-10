<?php

namespace App\Services\Graph;

use App\Models\Application;
use App\Models\Certification;
use App\Models\City;
use App\Models\Company;
use App\Models\Course;
use App\Models\Education;
use App\Models\Industry;
use App\Models\JobCategory;
use App\Models\JobPosting;
use App\Models\SeekerProfile;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Sinkronisasi MySQL → Neo4j (B1).
 *
 * - fullSync(): hapus isi graph, muat ulang semua data, hitung TRANSISI_KE, pasang constraint.
 * - sync($model) / remove($model): dipanggil observer saat data berubah. Semua penulisan memakai
 *   MERGE (berdasarkan properti id) sehingga data tidak dobel walau dijalankan berulang.
 *
 * Label    : Talenta(:FreshGraduate|:Profesional), Perusahaan(:Startup|:Korporasi), Industri, Kota,
 *            Pendidikan, Pekerjaan, Lowongan, Skill(:HardSkill:Programming|:DataAnalytics|:Cloud|:Security, :SoftSkill),
 *            Kursus(:Online|:Bootcamp), Sertifikasi
 * Relasi   : MEMILIKI_SKILL, MELAMAR, LULUSAN, TINGGAL_DI, MEMBUTUHKAN, UNTUK_POSISI, DIBUKA_OLEH, BERLOKASI_DI,
 *            BERGERAK_DI, BUTUH_SKILL, PRASYARAT_DARI, MENGAJARKAN, MEMVALIDASI, TRANSISI_KE (dihitung)
 */
class GraphSyncService
{
    /** Level skill target per level karier (dipakai skill gap & jalur karier). */
    public const TARGET_LEVEL = ['entry' => 2, 'junior' => 3, 'mid' => 3, 'senior' => 4, 'lead' => 4];
    public const LEVEL_NUM = ['entry' => 1, 'junior' => 2, 'mid' => 3, 'senior' => 4, 'lead' => 5];

    public function __construct(private Neo4jClient $neo)
    {
    }

    // ------------------------------------------------------------------ sinkron penuh

    /** @return array<string, int> jumlah node & relasi per jenis */
    public function fullSync(?callable $progress = null): array
    {
        $step = fn (string $msg) => $progress ? $progress($msg) : null;

        $step('Menghapus isi graph lama');
        $this->neo->run('MATCH (n) DETACH DELETE n');

        $step('Memasang constraint unik');
        $this->constraints();

        $step('Memuat data master');
        $this->industries(Industry::all());
        $this->cities(City::all());
        $this->educations(Education::all());
        $this->skills(Skill::with('prerequisites')->get());
        $this->jobCategories(JobCategory::with('skills')->get());
        $this->courses(Course::with('skills')->get());
        $this->certifications(Certification::with('skills')->get());

        $step('Memuat perusahaan, lowongan, talenta, lamaran');
        $this->companies(Company::all());
        $this->postings(JobPosting::with('skills')->get());
        $this->seekers(SeekerProfile::with(['user', 'skills'])->get());
        $this->applications(Application::all());

        $step('Menghitung relasi TRANSISI_KE antar-pekerjaan');
        $this->computeTransitions();

        return $this->stats();
    }

    public function constraints(): void
    {
        foreach (['Talenta', 'Perusahaan', 'Industri', 'Kota', 'Pendidikan', 'Pekerjaan', 'Lowongan', 'Skill', 'Kursus', 'Sertifikasi'] as $label) {
            $this->neo->run("CREATE CONSTRAINT {$label}_id IF NOT EXISTS FOR (n:{$label}) REQUIRE n.id IS UNIQUE");
        }
        foreach (['Skill' => 'nama', 'Pekerjaan' => 'nama', 'Industri' => 'nama', 'Kota' => 'nama', 'Kursus' => 'nama', 'Sertifikasi' => 'nama', 'Lowongan' => 'slug'] as $label => $prop) {
            $this->neo->run("CREATE CONSTRAINT {$label}_{$prop} IF NOT EXISTS FOR (n:{$label}) REQUIRE n.{$prop} IS UNIQUE");
        }
    }

    public function stats(): array
    {
        $nodes = $this->neo->run('MATCH (n) RETURN count(n) AS c')[0]['c'] ?? 0;
        $rels = $this->neo->run('MATCH ()-[r]->() RETURN count(r) AS c')[0]['c'] ?? 0;
        $labels = $this->neo->run('MATCH (n) UNWIND labels(n) AS l RETURN l AS label, count(*) AS jumlah ORDER BY jumlah DESC');
        $types = $this->neo->run('MATCH ()-[r]->() RETURN type(r) AS tipe, count(*) AS jumlah ORDER BY jumlah DESC');

        return ['nodes' => $nodes, 'relationships' => $rels, 'labels' => $labels, 'types' => $types];
    }

    // ------------------------------------------------------------------ sinkron per model (observer)

    public function sync(Model $m): void
    {
        $this->safely(function () use ($m) {
            match (true) {
                $m instanceof Industry       => $this->industries(collect([$m])),
                $m instanceof City           => $this->cities(collect([$m])),
                $m instanceof Education      => $this->educations(collect([$m])),
                $m instanceof Skill          => $this->skills(collect([$m->load('prerequisites')])),
                $m instanceof JobCategory    => tap($this->jobCategories(collect([$m->load('skills')])), fn () => $this->computeTransitions()),
                $m instanceof Course         => $this->courses(collect([$m->load('skills')])),
                $m instanceof Certification  => $this->certifications(collect([$m->load('skills')])),
                $m instanceof Company        => $this->companies(collect([$m])),
                $m instanceof JobPosting     => $this->postings(collect([$m->load('skills')])),
                $m instanceof SeekerProfile  => $this->seekers(collect([$m->load(['user', 'skills'])])),
                $m instanceof Application    => $this->applications(collect([$m])),
                $m instanceof User           => $m->seekerProfile ? $this->seekers(collect([$m->seekerProfile->load(['user', 'skills'])])) : null,
                default                      => null,
            };
        });
    }

    public function remove(Model $m): void
    {
        $label = match (true) {
            $m instanceof Industry => 'Industri', $m instanceof City => 'Kota', $m instanceof Education => 'Pendidikan',
            $m instanceof Skill => 'Skill', $m instanceof JobCategory => 'Pekerjaan', $m instanceof Course => 'Kursus',
            $m instanceof Certification => 'Sertifikasi', $m instanceof Company => 'Perusahaan', $m instanceof JobPosting => 'Lowongan',
            $m instanceof SeekerProfile => 'Talenta', default => null,
        };
        $this->safely(function () use ($m, $label) {
            if ($m instanceof Application) {
                $this->neo->run('MATCH ()-[r:MELAMAR {id: $id}]->() DELETE r', ['id' => $m->id]);
            } elseif ($label) {
                $this->neo->run("MATCH (n:{$label} {id: \$id}) DETACH DELETE n", ['id' => $m->id]);
                // Hapus juga lowongan milik perusahaan yang dihapus (cascade di MySQL)
                if ($m instanceof Company) {
                    $this->neo->run('MATCH (l:Lowongan {perusahaan_id: $id}) DETACH DELETE l', ['id' => $m->id]);
                }
            }
        });
    }

    /** Neo4j mati tidak boleh menghentikan Modul A: kesalahan dicatat ke log saja. */
    private function safely(callable $fn): void
    {
        if (! config('services.neo4j.sync_on_change') || ! $this->neo->available()) {
            return;
        }
        try {
            $fn();
        } catch (\Throwable $e) {
            Log::warning('Sinkronisasi Neo4j gagal: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------------ pemetaan per jenis data

    private function industries(Collection $items): void
    {
        $this->neo->run('UNWIND $rows AS r MERGE (n:Industri {id: r.id}) SET n.nama = r.nama, n.sektor = r.sektor',
            ['rows' => $items->map(fn ($i) => ['id' => $i->id, 'nama' => $i->name, 'sektor' => $i->sector])->values()->all()]);
    }

    private function cities(Collection $items): void
    {
        $this->neo->run('UNWIND $rows AS r MERGE (n:Kota {id: r.id}) SET n.nama = r.nama, n.provinsi = r.provinsi, n.pulau = r.pulau',
            ['rows' => $items->map(fn ($c) => ['id' => $c->id, 'nama' => $c->name, 'provinsi' => $c->province, 'pulau' => $c->island])->values()->all()]);
    }

    private function educations(Collection $items): void
    {
        $this->neo->run('UNWIND $rows AS r MERGE (n:Pendidikan {id: r.id}) SET n.nama = r.nama, n.jenjang = r.jenjang',
            ['rows' => $items->map(fn ($e) => ['id' => $e->id, 'nama' => $e->name, 'jenjang' => $e->level])->values()->all()]);
    }

    private function skills(Collection $items): void
    {
        $rows = $items->map(fn ($s) => ['id' => $s->id, 'nama' => $s->name, 'tipe' => $s->type, 'kategori' => $s->category,
            'esco_uri' => $s->esco_uri, 'esco_match' => $s->esco_match, 'onet' => $s->onet_example,
            'permintaan' => (int) $s->demand_score, 'persentil' => (int) $s->demand_pct,
            'prasyarat' => $s->prerequisites->map(fn ($p) => ['id' => $p->id, 'sumber' => $p->pivot->source,
                'dukungan' => $p->pivot->support !== null ? (float) $p->pivot->support : null])->all()])->values()->all();

        $this->neo->run(<<<'CYPHER'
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
            CYPHER);
    }
}
