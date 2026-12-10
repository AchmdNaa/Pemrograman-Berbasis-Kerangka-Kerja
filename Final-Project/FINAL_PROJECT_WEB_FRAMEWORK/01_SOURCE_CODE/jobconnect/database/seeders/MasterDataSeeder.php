<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\City;
use App\Models\Course;
use App\Models\Education;
use App\Models\Industry;
use App\Models\JobCategory;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data master: kota, industri, pendidikan, skill (+prasyarat), kategori pekerjaan (+skill),
 * kursus, dan sertifikasi. Data kursus bersifat contoh untuk keperluan demo.
 */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Data riil: database/data/referensi_esco_onet.json dibangkitkan dari ESCO v1.2.1 & O*NET 31.0
        // oleh database/data/builder/build_reference.py (lihat README di folder itu).
        $ref = json_decode(file_get_contents(database_path('data/referensi_esco_onet.json')), true);
        $refSkill = collect($ref['skills'])->keyBy('name');
        $refJob = collect($ref['jobs'])->keyBy('name');

        // ---------------- Kota ----------------
        foreach ([
            ['Surabaya', 'Jawa Timur', 'Jawa'], ['Sidoarjo', 'Jawa Timur', 'Jawa'], ['Malang', 'Jawa Timur', 'Jawa'],
            ['Jakarta Selatan', 'DKI Jakarta', 'Jawa'], ['Jakarta Pusat', 'DKI Jakarta', 'Jawa'], ['Tangerang', 'Banten', 'Jawa'],
            ['Bekasi', 'Jawa Barat', 'Jawa'], ['Bandung', 'Jawa Barat', 'Jawa'], ['Semarang', 'Jawa Tengah', 'Jawa'],
            ['Yogyakarta', 'DI Yogyakarta', 'Jawa'], ['Denpasar', 'Bali', 'Bali'], ['Medan', 'Sumatera Utara', 'Sumatera'],
            ['Palembang', 'Sumatera Selatan', 'Sumatera'], ['Makassar', 'Sulawesi Selatan', 'Sulawesi'], ['Balikpapan', 'Kalimantan Timur', 'Kalimantan'],
        ] as [$name, $prov, $island]) {
            City::create(['name' => $name, 'province' => $prov, 'island' => $island]);
        }

        // ---------------- Industri ----------------
        foreach ([
            ['Teknologi Informasi', 'Teknologi'], ['Telekomunikasi', 'Teknologi'], ['Fintech', 'Keuangan'],
            ['Perbankan', 'Keuangan'], ['E-commerce', 'Perdagangan'], ['Logistik', 'Transportasi'],
            ['Kesehatan', 'Jasa'], ['Konsultan TI', 'Jasa'], ['Pendidikan (EdTech)', 'Jasa'],
        ] as [$name, $sector]) {
            Industry::create(['name' => $name, 'sector' => $sector]);
        }

        // ---------------- Pendidikan ----------------
        foreach ([
            ['SMK Rekayasa Perangkat Lunak', 'SMA/SMK'], ['D3 Teknik Informatika', 'D3'], ['D4 Teknik Informatika', 'D4'],
            ['S1 Teknik Informatika', 'S1'], ['S1 Sistem Informasi', 'S1'], ['S1 Statistika', 'S1'],
            ['S1 Teknik Elektro', 'S1'], ['S1 Matematika', 'S1'], ['S2 Ilmu Komputer', 'S2'],
        ] as [$name, $level]) {
            Education::create(['name' => $name, 'level' => $level]);
        }

        // ---------------- Skill ----------------
        $skills = [
            'programming' => [
                'Python' => 'Bahasa pemrograman serbaguna untuk web, data, dan otomasi.',
                'Java' => 'Bahasa berorientasi objek untuk aplikasi enterprise dan Android.',
                'JavaScript' => 'Bahasa utama untuk interaktivitas web di sisi klien maupun server.',
                'TypeScript' => 'JavaScript dengan tipe statis untuk aplikasi skala besar.',
                'PHP' => 'Bahasa server-side yang banyak dipakai untuk aplikasi web.',
                'Kotlin' => 'Bahasa modern untuk pengembangan aplikasi Android.',
                'Go' => 'Bahasa compiled untuk layanan backend berperforma tinggi.',
                'HTML & CSS' => 'Dasar struktur dan tampilan halaman web.',
                'Laravel' => 'Framework PHP berbasis MVC.',
                'React' => 'Library JavaScript untuk membangun antarmuka pengguna.',
                'Node.js' => 'Runtime JavaScript untuk aplikasi server.',
                'Git' => 'Sistem kontrol versi untuk kolaborasi kode.',
                'REST API' => 'Perancangan dan integrasi layanan web berbasis HTTP.',
                'Flutter' => 'Framework lintas platform untuk aplikasi mobile.',
                'Software Testing' => 'Pengujian perangkat lunak manual dan otomatis.',
            ],
            'data_analytics' => [
                'SQL' => 'Bahasa kueri untuk basis data relasional.',
                'Excel' => 'Pengolahan data dengan spreadsheet, rumus, dan pivot table.',
                'Statistika' => 'Statistika deskriptif dan inferensial untuk analisis data.',
                'Pandas' => 'Library Python untuk manipulasi data tabular.',
                'Power BI' => 'Tool business intelligence untuk dashboard interaktif.',
                'Tableau' => 'Tool visualisasi data dan dashboard.',
                'Data Visualization' => 'Menyajikan data dalam grafik yang mudah dipahami.',
                'Machine Learning' => 'Membangun model prediktif dari data.',
                'Deep Learning' => 'Jaringan saraf tiruan untuk citra, teks, dan suara.',
                'ETL' => 'Proses extract, transform, load data ke data warehouse.',
                'Apache Spark' => 'Pemrosesan data besar secara terdistribusi.',
                'NLP' => 'Pemrosesan bahasa alami.',
            ],
            'cloud' => [
                'Linux' => 'Administrasi sistem operasi Linux.',
                'Networking' => 'Dasar jaringan komputer: TCP/IP, DNS, routing.',
                'Docker' => 'Containerisasi aplikasi.',
                'Kubernetes' => 'Orkestrasi container.',
                'AWS' => 'Layanan cloud Amazon Web Services.',
                'Google Cloud' => 'Layanan cloud Google Cloud Platform.',
                'CI/CD' => 'Otomasi build, test, dan deployment.',
                'Terraform' => 'Infrastructure as Code.',
            ],
            'security' => [
                'Network Security' => 'Keamanan jaringan: firewall, IDS/IPS, segmentasi.',
                'Web Security' => 'Keamanan aplikasi web berdasarkan OWASP Top 10.',
                'Penetration Testing' => 'Pengujian penetrasi untuk menemukan celah keamanan.',
                'SIEM' => 'Pemantauan log dan korelasi event keamanan.',
                'Incident Response' => 'Penanganan dan pemulihan insiden keamanan.',
                'Cryptography' => 'Prinsip enkripsi, hashing, dan tanda tangan digital.',
                'Digital Forensics' => 'Investigasi bukti digital.',
            ],
            'soft' => [
                'Komunikasi' => 'Menyampaikan ide secara jelas lisan maupun tulisan.',
                'Kerja Tim' => 'Berkolaborasi efektif dalam tim.',
                'Problem Solving' => 'Menganalisis masalah dan menemukan solusi.',
                'Berpikir Kritis' => 'Mengevaluasi informasi secara objektif.',
                'Manajemen Waktu' => 'Mengatur prioritas dan tenggat.',
                'Kepemimpinan' => 'Memimpin dan mengembangkan anggota tim.',
            ],
        ];
        $S = [];
        foreach ($skills as $category => $list) {
            foreach ($list as $name => $desc) {
                $r = $refSkill[$name] ?? [];
                $S[$name] = Skill::create([
                    'name' => $name, 'type' => $category === 'soft' ? 'soft' : 'hard',
                    'category' => $category, 'description' => $desc,
                    'esco_uri' => $r['esco_uri'] ?? null, 'esco_match' => $r['esco_match'] ?? 'none',
                    'onet_example' => $r['onet_example'] ?? null,
                    'demand_score' => $r['demand_score'] ?? 0, 'demand_pct' => $r['demand_pct'] ?? 0,
                ]);
            }
        }

        // Prasyarat: [skill => [prasyarat...]]
        foreach ([
            'TypeScript' => ['JavaScript'], 'React' => ['JavaScript', 'HTML & CSS'], 'Node.js' => ['JavaScript'],
            'Laravel' => ['PHP'], 'Kotlin' => ['Java'], 'REST API' => ['HTML & CSS'], 'Flutter' => ['Git'],
            'Pandas' => ['Python'], 'Machine Learning' => ['Python', 'Statistika'], 'Deep Learning' => ['Machine Learning'],
            'NLP' => ['Machine Learning'], 'Apache Spark' => ['Python', 'SQL'], 'Power BI' => ['Excel'],
            'Tableau' => ['Data Visualization'], 'Data Visualization' => ['Excel'], 'ETL' => ['SQL'],
            'Docker' => ['Linux'], 'Kubernetes' => ['Docker'], 'AWS' => ['Linux', 'Networking'], 'Google Cloud' => ['Linux'],
            'CI/CD' => ['Git'], 'Terraform' => ['AWS'], 'Network Security' => ['Networking'], 'SIEM' => ['Network Security'],
            'Incident Response' => ['SIEM'], 'Penetration Testing' => ['Network Security', 'Web Security'],
            'Web Security' => ['HTML & CSS'], 'Digital Forensics' => ['Linux'], 'Software Testing' => ['Git'],
        ] as $skill => $pre) {
            $S[$skill]->prerequisites()->attach(collect($pre)->mapWithKeys(function ($p) use ($ref, $skill, $S) {
                $r = collect($ref['prerequisites'])->first(fn ($x) => $x['skill'] === $skill && $x['prerequisite'] === $p);

                return [$S[$p]->id => ['source' => $r['source'] ?? 'kurasi', 'support' => $r['onet_cooccurrence'] ?? null]];
            })->all());
        }

        // ---------------- Kategori pekerjaan (posisi) ----------------
        // [nama, level, ikon, skill essential, skill optional, deskripsi]
        // Relasi skill diambil dari file referensi beserta sumbernya (ESCO / O*NET / ESCO+O*NET / kurasi)
        // dan kutipan buktinya; daftar di bawah dipakai bila file referensi tidak ada.
        $jobs = [
            ['Junior Web Developer', 'entry', 'code-slash', ['HTML & CSS', 'JavaScript', 'PHP', 'Git'], ['SQL', 'Kerja Tim'], 'Membangun dan memelihara halaman web sederhana.'],
            ['Frontend Developer', 'junior', 'window', ['HTML & CSS', 'JavaScript', 'React', 'Git'], ['TypeScript', 'REST API'], 'Mengembangkan antarmuka web yang responsif.'],
            ['Backend Developer', 'junior', 'server', ['PHP', 'Laravel', 'SQL', 'REST API', 'Git'], ['Docker', 'Linux'], 'Membangun API dan logika bisnis di sisi server.'],
            ['Fullstack Developer', 'mid', 'stack', ['JavaScript', 'React', 'Node.js', 'SQL', 'REST API', 'Git'], ['TypeScript', 'Docker'], 'Mengembangkan aplikasi web dari frontend hingga backend.'],
            ['Mobile Developer', 'junior', 'phone', ['Kotlin', 'Java', 'REST API', 'Git'], ['Flutter', 'Kerja Tim'], 'Mengembangkan aplikasi Android.'],
            ['QA Engineer', 'junior', 'bug', ['Software Testing', 'JavaScript', 'Git', 'Berpikir Kritis'], ['REST API', 'CI/CD'], 'Menjamin kualitas perangkat lunak melalui pengujian.'],
            ['Senior Software Engineer', 'senior', 'cpu', ['Go', 'REST API', 'SQL', 'Docker', 'CI/CD', 'Problem Solving'], ['Kubernetes', 'Kepemimpinan'], 'Merancang sistem backend skala besar dan membimbing engineer junior.'],
            ['Engineering Manager', 'lead', 'people', ['Kepemimpinan', 'Komunikasi', 'Problem Solving', 'Manajemen Waktu', 'CI/CD'], ['Kubernetes', 'Go'], 'Memimpin tim engineering dan proses pengembangan.'],
            ['Junior Data Analyst', 'entry', 'table', ['Excel', 'SQL', 'Statistika'], ['Power BI', 'Komunikasi'], 'Mengolah data dan membuat laporan rutin.'],
            ['Data Analyst', 'junior', 'bar-chart-line', ['SQL', 'Python', 'Pandas', 'Statistika', 'Data Visualization'], ['Power BI', 'Tableau'], 'Menganalisis data untuk menghasilkan insight bisnis.'],
            ['Business Intelligence Analyst', 'mid', 'graph-up', ['SQL', 'Power BI', 'Tableau', 'Data Visualization', 'Komunikasi'], ['ETL', 'Excel'], 'Membangun dashboard dan model data untuk manajemen.'],
            ['Data Engineer', 'mid', 'diagram-3', ['Python', 'SQL', 'ETL', 'Apache Spark', 'Docker'], ['AWS', 'Google Cloud'], 'Membangun pipeline dan infrastruktur data.'],
            ['Data Scientist', 'mid', 'cpu-fill', ['Python', 'Pandas', 'Statistika', 'Machine Learning', 'SQL'], ['Deep Learning', 'NLP'], 'Membangun model machine learning untuk masalah bisnis.'],
            ['Machine Learning Engineer', 'senior', 'robot', ['Python', 'Machine Learning', 'Deep Learning', 'Docker', 'Google Cloud'], ['Kubernetes', 'NLP'], 'Membawa model machine learning ke produksi.'],
            ['IT Support', 'entry', 'headset', ['Linux', 'Networking', 'Komunikasi', 'Problem Solving'], ['Kerja Tim'], 'Menangani masalah perangkat dan jaringan pengguna.'],
            ['System Administrator', 'junior', 'hdd-network', ['Linux', 'Networking', 'Docker', 'Problem Solving'], ['AWS', 'Network Security'], 'Mengelola server dan infrastruktur TI.'],
            ['DevOps Engineer', 'mid', 'infinity', ['Linux', 'Docker', 'Kubernetes', 'CI/CD', 'AWS'], ['Terraform', 'Go'], 'Mengotomasi build, deployment, dan operasional.'],
            ['Cloud Engineer', 'senior', 'cloud', ['AWS', 'Google Cloud', 'Terraform', 'Kubernetes', 'Networking'], ['Network Security', 'Kepemimpinan'], 'Merancang arsitektur cloud yang andal dan efisien.'],
            ['SOC Analyst', 'junior', 'shield-check', ['Networking', 'Network Security', 'SIEM', 'Linux'], ['Incident Response', 'Komunikasi'], 'Memantau dan menganalisis alert keamanan.'],
            ['Penetration Tester', 'mid', 'shield-exclamation', ['Web Security', 'Penetration Testing', 'Network Security', 'Linux', 'Python'], ['Cryptography'], 'Menguji keamanan sistem dengan simulasi serangan.'],
            ['Security Engineer', 'senior', 'shield-lock', ['Network Security', 'Incident Response', 'Cryptography', 'AWS', 'SIEM'], ['Digital Forensics', 'Kepemimpinan'], 'Merancang dan menerapkan kontrol keamanan organisasi.'],
        ];
        foreach ($jobs as [$name, $level, $icon, $ess, $opt, $desc]) {
            $r = $refJob[$name] ?? null;
            $job = JobCategory::create([
                'name' => $name, 'slug' => Str::slug($name), 'career_level' => $level, 'icon' => $icon, 'description' => $desc,
                'esco_uri' => $r['esco_uri'] ?? null, 'esco_match' => $r['esco_match'] ?? null, 'isco_code' => $r['isco_code'] ?? null,
                'onet_soc' => $r ? implode(',', $r['onet_soc']) : null, 'job_zone' => $r['job_zone'] ?? null,
            ]);
            $attach = [];
            if ($r) {
                foreach ($r['skills'] as $rel) {
                    $attach[$S[$rel['skill']]->id] = ['type' => $rel['type'], 'source' => $rel['source'], 'evidence' => implode(' | ', $rel['evidence'])];
                }
            } else {
                foreach ($ess as $s) {
                    $attach[$S[$s]->id] = ['type' => 'essential'];
                }
                foreach ($opt as $s) {
                    $attach[$S[$s]->id] = ['type' => 'optional'];
                }
            }
            $job->skills()->attach($attach);
        }

        // ---------------- Kursus (contoh) ----------------
        // [nama, penyedia, tipe, harga, jam, rating, [skill => result_level]]
        foreach ([
            ['Dasar Pemrograman Python', 'Dicoding', 'online', 0, 30, 4.7, ['Python' => 2]],
            ['Python untuk Analisis Data', 'MySkill', 'online', 99000, 20, 4.6, ['Python' => 3, 'Pandas' => 3]],
            ['SQL dari Nol hingga Mahir', 'Udemy', 'online', 149000, 18, 4.5, ['SQL' => 3]],
            ['Excel untuk Bisnis', 'MySkill', 'online', 79000, 12, 4.4, ['Excel' => 3]],
            ['Statistika Terapan', 'Coursera', 'online', 450000, 40, 4.6, ['Statistika' => 3]],
            ['Visualisasi Data dengan Power BI', 'Udemy', 'online', 169000, 15, 4.5, ['Power BI' => 3, 'Data Visualization' => 3]],
            ['Tableau untuk Pemula', 'Coursera', 'online', 350000, 16, 4.4, ['Tableau' => 3, 'Data Visualization' => 2]],
            ['Bootcamp Data Science', 'Purwadhika', 'bootcamp', 15000000, 360, 4.6, ['Python' => 4, 'Pandas' => 4, 'Machine Learning' => 3, 'Statistika' => 3]],
            ['Bootcamp Data Analytics', 'RevoU', 'bootcamp', 9500000, 240, 4.7, ['SQL' => 4, 'Power BI' => 3, 'Excel' => 4, 'Data Visualization' => 3]],
            ['Machine Learning Terapan', 'Dicoding', 'online', 0, 60, 4.8, ['Machine Learning' => 3]],
            ['Deep Learning Specialization', 'Coursera', 'online', 750000, 80, 4.8, ['Deep Learning' => 4, 'Machine Learning' => 4]],
            ['Data Engineering dengan Spark', 'Udemy', 'online', 199000, 25, 4.3, ['Apache Spark' => 3, 'ETL' => 3]],
            ['Membangun Web dengan HTML, CSS, dan JavaScript', 'Dicoding', 'online', 0, 45, 4.7, ['HTML & CSS' => 3, 'JavaScript' => 2]],
            ['Bootcamp Fullstack JavaScript', 'Hacktiv8', 'bootcamp', 20000000, 480, 4.6, ['JavaScript' => 4, 'React' => 4, 'Node.js' => 4, 'REST API' => 3]],
            ['Laravel untuk Pemula', 'Udemy', 'online', 129000, 20, 4.5, ['Laravel' => 3, 'PHP' => 3]],
            ['Pengembangan Aplikasi Android dengan Kotlin', 'Dicoding', 'online', 0, 90, 4.8, ['Kotlin' => 3]],
            ['Git dan GitHub untuk Kolaborasi', 'MySkill', 'online', 49000, 6, 4.5, ['Git' => 3]],
            ['Docker dan Kubernetes Praktis', 'Udemy', 'online', 189000, 22, 4.6, ['Docker' => 3, 'Kubernetes' => 3]],
            ['Bootcamp DevOps Engineer', 'Binar Academy', 'bootcamp', 12000000, 300, 4.4, ['Docker' => 4, 'CI/CD' => 4, 'Kubernetes' => 3, 'Linux' => 3]],
            ['AWS Cloud Practitioner Essentials', 'AWS Skill Builder', 'online', 0, 8, 4.5, ['AWS' => 2]],
            ['Administrasi Sistem Linux', 'Coursera', 'online', 300000, 30, 4.5, ['Linux' => 3, 'Networking' => 2]],
            ['Dasar Keamanan Siber', 'Cisco Networking Academy', 'online', 0, 30, 4.6, ['Network Security' => 2, 'Networking' => 2]],
            ['Ethical Hacking & Web Security', 'Udemy', 'online', 219000, 28, 4.6, ['Web Security' => 3, 'Penetration Testing' => 3]],
            ['Bootcamp Cyber Security', 'Hacktiv8', 'bootcamp', 18000000, 400, 4.5, ['Network Security' => 4, 'SIEM' => 3, 'Incident Response' => 3, 'Penetration Testing' => 3]],
            ['Komunikasi Efektif di Tempat Kerja', 'Coursera', 'online', 250000, 10, 4.3, ['Komunikasi' => 3, 'Kerja Tim' => 3]],
        ] as [$name, $prov, $type, $price, $hours, $rating, $sk]) {
            $c = Course::create(['name' => $name, 'provider' => $prov, 'type' => $type, 'price' => $price, 'duration_hours' => $hours, 'rating' => $rating]);
            $c->skills()->attach(collect($sk)->mapWithKeys(fn ($lvl, $s) => [$S[$s]->id => ['result_level' => $lvl]])->all());
        }

        // ---------------- Sertifikasi ----------------
        foreach ([
            ['AWS Certified Cloud Practitioner', 'Amazon Web Services', 3, ['AWS', 'Networking']],
            ['Google Data Analytics Professional Certificate', 'Google', null, ['SQL', 'Data Visualization', 'Excel']],
            ['Microsoft Certified: Power BI Data Analyst', 'Microsoft', 1, ['Power BI', 'Data Visualization']],
            ['TensorFlow Developer Certificate', 'Google', 3, ['Deep Learning', 'Python']],
            ['Certified Kubernetes Administrator (CKA)', 'Cloud Native Computing Foundation', 2, ['Kubernetes', 'Docker', 'Linux']],
            ['CompTIA Security+', 'CompTIA', 3, ['Network Security', 'Cryptography']],
            ['Certified Ethical Hacker (CEH)', 'EC-Council', 3, ['Penetration Testing', 'Web Security']],
            ['Oracle Certified Professional: Java SE Developer', 'Oracle', null, ['Java']],
            ['Sertifikasi Kompetensi Junior Web Developer', 'BNSP', 3, ['HTML & CSS', 'JavaScript', 'PHP']],
            ['Google Professional Cloud Architect', 'Google Cloud', 2, ['Google Cloud', 'Terraform']],
            ['Tableau Desktop Specialist', 'Tableau', null, ['Tableau']],
            ['Cisco Certified Network Associate (CCNA)', 'Cisco', 3, ['Networking', 'Network Security']],
        ] as [$name, $issuer, $valid, $sk]) {
            $cert = Certification::create(['name' => $name, 'issuer' => $issuer, 'validity_years' => $valid]);
            $cert->skills()->attach(collect($sk)->map(fn ($s) => $S[$s]->id)->all());
        }
    }
}
