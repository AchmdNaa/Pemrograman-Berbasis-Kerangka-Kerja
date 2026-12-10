<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\City;
use App\Models\Company;
use App\Models\Education;
use App\Models\Industry;
use App\Models\JobCategory;
use App\Models\JobPosting;
use App\Models\SeekerProfile;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Data contoh JobConnect (±270 entitas → ±270 node Neo4j, >1.000 relasi).
 * Memakai generator acak dengan seed tetap agar data sama di setiap laptop anggota.
 * Semua password akun contoh: Password123
 */
class DatabaseSeeder extends Seeder
{
    private const PASSWORD = 'Password123';

    public function run(): void
    {
        mt_srand(2026);
        // Matikan sinkron otomatis per data saat seeding; isi Neo4j dengan: php artisan graph:sync
        config(['services.neo4j.sync_on_change' => false]);
        // Patok "hari ini" sekali di awal agar tanggal relatif konsisten
        $now = Carbon::now()->startOfMinute();

        $this->call(MasterDataSeeder::class);

        $city = City::pluck('id', 'name');
        $ind = Industry::pluck('id', 'name');
        $edu = Education::pluck('id', 'name');
        $jobs = JobCategory::with('skills')->get()->keyBy('name');
        $skill = Skill::pluck('id', 'name');
        $skillName = Skill::pluck('name', 'id');

        $admin = User::create(['name' => 'Administrator JobConnect', 'email' => 'admin@jobconnect.test', 'password' => self::PASSWORD, 'role' => 'admin', 'phone' => '081200000001']);

        // ================= Perusahaan + lowongan =================
        // [nama, email HR, industri, kota, size, karyawan, tahun berdiri, verified, deskripsi, posisi yang dibuka]
        $companyData = [
            ['PT Nusantara Digital Solusi', 'hr@nusantaradigital.test', 'Teknologi Informasi', 'Surabaya', 'korporasi', '201-500', 2012, true, 'Software house yang membantu instansi dan UMKM melakukan transformasi digital.', ['Backend Developer', 'Frontend Developer', 'Junior Web Developer', 'QA Engineer']],
            ['PT Data Insight Indonesia', 'karir@datainsight.test', 'Konsultan TI', 'Jakarta Selatan', 'korporasi', '201-500', 2015, true, 'Konsultan data dan business intelligence untuk ritel, perbankan, dan telekomunikasi.', ['Data Analyst', 'Data Engineer', 'Business Intelligence Analyst', 'Junior Data Analyst']],
            ['PT Garuda Siber Aman', 'recruitment@garudasiber.test', 'Konsultan TI', 'Bandung', 'startup', '11-50', 2019, true, 'Penyedia layanan SOC, penetration testing, dan pelatihan keamanan siber.', ['SOC Analyst', 'Penetration Tester', 'Security Engineer']],
            ['PT Kilat Logistik Nusantara', 'hrd@kilatlogistik.test', 'Logistik', 'Sidoarjo', 'korporasi', '1000+', 2005, true, 'Perusahaan logistik dengan jaringan gudang di seluruh Jawa dan Bali.', ['Data Analyst', 'IT Support', 'Backend Developer']],
            ['PT Bayar Cepat Teknologi', 'talent@bayarcepat.test', 'Fintech', 'Jakarta Selatan', 'startup', '51-200', 2018, true, 'Startup pembayaran digital untuk merchant dan UMKM.', ['Backend Developer', 'Mobile Developer', 'Security Engineer', 'DevOps Engineer']],
            ['PT Bank Digital Sejahtera', 'rekrutmen@bankdigital.test', 'Perbankan', 'Jakarta Pusat', 'korporasi', '1000+', 1998, true, 'Bank dengan layanan perbankan digital end-to-end.', ['Data Scientist', 'Security Engineer', 'Senior Software Engineer', 'SOC Analyst']],
            ['PT Belanja Mudah Indonesia', 'careers@belanjamudah.test', 'E-commerce', 'Jakarta Selatan', 'korporasi', '501-1000', 2014, true, 'Marketplace dengan jutaan produk dari penjual lokal.', ['Fullstack Developer', 'Data Scientist', 'Machine Learning Engineer', 'Frontend Developer']],
            ['PT Telekomunikasi Andalas', 'hc@telandalas.test', 'Telekomunikasi', 'Medan', 'korporasi', '1000+', 2001, true, 'Penyedia layanan internet dan jaringan untuk wilayah Sumatera.', ['System Administrator', 'Cloud Engineer', 'IT Support', 'SOC Analyst']],
            ['PT Sehat Sentosa Medika', 'hr@sehatsentosa.test', 'Kesehatan', 'Semarang', 'korporasi', '201-500', 2010, true, 'Jaringan klinik dan sistem rekam medis elektronik.', ['Backend Developer', 'IT Support', 'Data Analyst']],
            ['PT Ruang Belajar Kita', 'people@ruangbelajar.test', 'Pendidikan (EdTech)', 'Yogyakarta', 'startup', '51-200', 2017, true, 'Platform belajar daring untuk pelajar dan mahasiswa.', ['Frontend Developer', 'Mobile Developer', 'Data Analyst']],
            ['PT Awan Komputasi Indonesia', 'jobs@awankomputasi.test', 'Teknologi Informasi', 'Tangerang', 'startup', '51-200', 2016, true, 'Penyedia layanan cloud lokal dan managed Kubernetes.', ['DevOps Engineer', 'Cloud Engineer', 'System Administrator']],
            ['PT Inovasi Kode Bersama', 'hello@inovasikode.test', 'Teknologi Informasi', 'Malang', 'startup', '11-50', 2020, true, 'Software house kecil yang fokus pada aplikasi web dan mobile.', ['Junior Web Developer', 'Mobile Developer', 'Fullstack Developer']],
            ['PT Pintar Analitika', 'recruit@pintaranalitika.test', 'Konsultan TI', 'Surabaya', 'startup', '11-50', 2021, true, 'Startup analitik data dan AI untuk industri manufaktur.', ['Data Scientist', 'Machine Learning Engineer', 'Data Engineer']],
            ['PT Pulau Dewata Kreatif', 'karir@dewatakreatif.test', 'E-commerce', 'Denpasar', 'startup', '11-50', 2019, true, 'Platform pemasaran digital untuk pelaku pariwisata Bali.', ['Frontend Developer', 'Junior Web Developer']],
            ['PT Celebes Teknologi', 'hr@celebestek.test', 'Teknologi Informasi', 'Makassar', 'startup', '11-50', 2020, true, 'Pengembang solusi digital untuk pemerintah daerah di Sulawesi.', ['Backend Developer', 'IT Support', 'Junior Data Analyst']],
            ['PT Borneo Energi Digital', 'hr@borneoenergi.test', 'Teknologi Informasi', 'Balikpapan', 'korporasi', '501-1000', 2008, true, 'Divisi TI grup energi yang mengelola sistem operasional lapangan.', ['System Administrator', 'Data Engineer', 'Security Engineer']],
            ['PT Sriwijaya Sistem Informasi', 'karir@sriwijayasi.test', 'Konsultan TI', 'Palembang', 'startup', '11-50', 2018, true, 'Konsultan sistem informasi untuk sektor perkebunan.', ['Fullstack Developer', 'QA Engineer']],
            ['PT Investasi Pintar Nusantara', 'talenta@investasipintar.test', 'Fintech', 'Bandung', 'startup', '51-200', 2019, true, 'Aplikasi investasi reksa dana dan saham untuk pemula.', ['Senior Software Engineer', 'Data Scientist', 'Penetration Tester', 'Engineering Manager']],
            ['PT Bekasi Smart Factory', 'hrd@smartfactory.test', 'Teknologi Informasi', 'Bekasi', 'korporasi', '201-500', 2011, false, 'Integrator sistem IoT untuk pabrik (menunggu verifikasi).', ['Data Engineer', 'IT Support']],
            ['PT Startup Baru Sejahtera', 'founder@startupbaru.test', 'Fintech', 'Malang', 'startup', '1-10', 2026, false, 'Startup fintech tahap awal untuk pencatatan keuangan warung (menunggu verifikasi).', ['Fullstack Developer']],
        ];

        // Level minimum skill wajib berdasarkan level karier posisi
        $minLevelByCareer = ['entry' => 2, 'junior' => 3, 'mid' => 3, 'senior' => 4, 'lead' => 4];
        $expByCareer = ['entry' => 0, 'junior' => 1, 'mid' => 3, 'senior' => 5, 'lead' => 7];
        $salaryByCareer = ['entry' => [4500000, 6500000], 'junior' => [6500000, 10000000], 'mid' => [10000000, 16000000], 'senior' => [16000000, 26000000], 'lead' => [25000000, 40000000]];
        $workTypes = ['full_time', 'full_time', 'full_time', 'full_time', 'contract', 'internship'];
        $modes = ['onsite', 'hybrid', 'hybrid', 'remote'];

        $companies = [];
        $postings = [];
        foreach ($companyData as $ci => [$name, $email, $industry, $cityName, $size, $range, $year, $verified, $desc, $positions]) {
            $hr = User::create([
                'name' => 'HRD ' . Str::of($name)->after('PT ')->words(2, ''), 'email' => $email, 'password' => self::PASSWORD,
                'role' => 'company', 'phone' => '0812' . str_pad((string) (3100000 + $ci * 7), 8, '0', STR_PAD_LEFT),
            ]);
            $company = Company::create([
                'user_id' => $hr->id, 'industry_id' => $ind[$industry], 'city_id' => $city[$cityName], 'name' => $name, 'slug' => Str::slug($name),
                'size' => $size, 'employee_range' => $range, 'founded_year' => $year, 'address' => 'Jl. Contoh No. ' . ($ci + 10) . ', ' . $cityName,
                'website' => 'https://' . Str::after($email, '@'), 'description' => $desc, 'verified' => $verified,
                'verified_at' => $verified ? $now->copy()->subDays(60 - $ci) : null,
            ]);
            $companies[] = $company;

            foreach ($positions as $pi => $jobName) {
                $job = $jobs[$jobName];
                $level = $job->career_level;
                [$smin, $smax] = $salaryByCareer[$level];
                $age = mt_rand(1, 28);
                $type = $level === 'entry' && mt_rand(0, 2) === 0 ? 'internship' : $workTypes[mt_rand(0, count($workTypes) - 1)];
                if ($type === 'internship') {
                    [$smin, $smax] = [2500000, 4000000];
                }
                $status = ! $verified ? 'draft' : ($pi === 3 && $ci % 3 === 0 ? 'closed' : 'open');
                $deadline = $status === 'closed' ? $now->copy()->subDays(mt_rand(1, 10)) : $now->copy()->addDays(mt_rand(10, 45));
                $title = $type === 'internship' ? "Magang {$jobName}" : $jobName;
                $cityId = $job->name === 'Data Analyst' && $ci === 3 ? $city['Surabaya'] : $city[$cityName];

                $p = JobPosting::create([
                    'company_id' => $company->id, 'job_category_id' => $job->id, 'city_id' => $cityId,
                    'title' => $title, 'slug' => Str::slug($title . ' ' . $name) . '-' . (count($postings) + 1),
                    'work_type' => $type, 'work_mode' => $modes[mt_rand(0, 3)],
                    'salary_min' => $smin + mt_rand(0, 4) * 250000, 'salary_max' => $smax + mt_rand(0, 4) * 500000,
                    'min_experience' => $type === 'internship' ? 0 : $expByCareer[$level], 'quota' => mt_rand(1, 4),
                    'description' => "{$name} membuka posisi {$title}. {$job->description}\n\nTanggung jawab:\n- Berkolaborasi dengan tim lintas fungsi\n- Menyelesaikan pekerjaan sesuai standar kualitas perusahaan\n- Mendokumentasikan pekerjaan secara rapi",
                    'requirements' => "- Pendidikan minimal D3/S1 bidang terkait\n- Menguasai skill wajib yang tercantum\n- Mampu bekerja dalam tim dan berkomunikasi dengan baik",
                    'posted_at' => $status === 'draft' ? null : $now->copy()->subDays($age)->toDateString(),
                    'deadline' => $deadline->toDateString(), 'status' => $status, 'views' => mt_rand(15, 400),
                ]);
                $p->forceFill(['created_at' => $now->copy()->subDays($age + 1), 'updated_at' => $now->copy()->subDays($age)])->saveQuietly();

                // Skill lowongan diturunkan dari skill posisi: essential → wajib, optional → tidak wajib
                $attach = [];
                foreach ($job->skills as $s) {
                    $isReq = $s->pivot->type === 'essential';
                    $min = $isReq ? max(1, min(5, $minLevelByCareer[$level] + (mt_rand(0, 3) === 0 ? -1 : 0))) : 2;
                    if ($type === 'internship') {
                        $min = max(1, $min - 1);
                    }
                    $attach[$s->id] = ['is_required' => $isReq, 'min_level' => $min];
                }
                // Variasi: tambahan 1 soft skill opsional
                $soft = ['Komunikasi', 'Kerja Tim', 'Problem Solving', 'Berpikir Kritis', 'Manajemen Waktu'][mt_rand(0, 4)];
                $attach[$skill[$soft]] ??= ['is_required' => false, 'min_level' => 2];
                $p->skills()->attach($attach);
                $postings[] = $p->load('skills', 'company', 'category');
            }
        }

        // Logo contoh (file disalin oleh SampleFilesSeeder)
        foreach (['nusantara', 'datainsight', 'garuda'] as $i => $file) {
            $companies[$i]->update(['logo' => "logos/{$file}.png"]);
        }

        // ================= Pencari kerja =================
        $first = ['Achmad', 'Siti', 'Budi', 'Dewi', 'Rizky', 'Nur', 'Fajar', 'Intan', 'Andi', 'Putri', 'Dimas', 'Ayu', 'Yoga', 'Rina', 'Agus', 'Fitri', 'Hendra', 'Lestari', 'Bayu', 'Mega',
            'Reza', 'Nadia', 'Galih', 'Sari', 'Wahyu', 'Kartika', 'Ilham', 'Anisa', 'Rafi', 'Dinda'];
        $last = ['Pratama', 'Rahmawati', 'Santoso', 'Lestari', 'Hidayat', 'Aini', 'Permatasari', 'Saputra', 'Wulandari', 'Kurniawan', 'Nugroho', 'Maharani', 'Setiawan', 'Purnamasari',
            'Wibowo', 'Utami', 'Firmansyah', 'Anggraini', 'Ramadhan', 'Safitri'];
        $female = ['Siti', 'Dewi', 'Nur', 'Intan', 'Putri', 'Ayu', 'Rina', 'Fitri', 'Lestari', 'Mega', 'Nadia', 'Sari', 'Kartika', 'Anisa', 'Dinda'];
        $cityWeights = ['Surabaya' => 9, 'Jakarta Selatan' => 8, 'Bandung' => 6, 'Yogyakarta' => 5, 'Malang' => 5, 'Sidoarjo' => 4, 'Semarang' => 4, 'Jakarta Pusat' => 3,
            'Tangerang' => 3, 'Bekasi' => 3, 'Denpasar' => 2, 'Medan' => 3, 'Makassar' => 2, 'Palembang' => 2, 'Balikpapan' => 1];
        $eduByField = [
            'dev' => ['S1 Teknik Informatika', 'S1 Sistem Informasi', 'D3 Teknik Informatika', 'D4 Teknik Informatika', 'SMK Rekayasa Perangkat Lunak'],
            'data' => ['S1 Statistika', 'S1 Teknik Informatika', 'S1 Matematika', 'S1 Sistem Informasi', 'S2 Ilmu Komputer'],
            'infra' => ['S1 Teknik Elektro', 'S1 Teknik Informatika', 'D3 Teknik Informatika', 'D4 Teknik Informatika'],
            'sec' => ['S1 Teknik Informatika', 'S1 Teknik Elektro', 'S2 Ilmu Komputer'],
        ];
        $fieldOf = fn (string $job) => match (true) {
            str_contains($job, 'Data') || str_contains($job, 'Intelligence') || str_contains($job, 'Machine') => 'data',
            in_array($job, ['IT Support', 'System Administrator', 'DevOps Engineer', 'Cloud Engineer'], true) => 'infra',
            in_array($job, ['SOC Analyst', 'Penetration Tester', 'Security Engineer'], true) => 'sec',
            default => 'dev',
        };
        $pickWeighted = function (array $w) {
            $r = mt_rand(1, array_sum($w));
            foreach ($w as $k => $v) {
                if (($r -= $v) <= 0) {
                    return $k;
                }
            }

            return array_key_first($w);
        };
        // Posisi target pencari kerja (lebih banyak di level entry/junior)
        $targetPool = ['Junior Web Developer', 'Frontend Developer', 'Backend Developer', 'Backend Developer', 'Fullstack Developer', 'Mobile Developer', 'QA Engineer',
            'Junior Data Analyst', 'Data Analyst', 'Data Analyst', 'Business Intelligence Analyst', 'Data Engineer', 'Data Scientist', 'Data Scientist',
            'IT Support', 'System Administrator', 'DevOps Engineer', 'SOC Analyst', 'SOC Analyst', 'Penetration Tester', 'Senior Software Engineer', 'Machine Learning Engineer', 'Cloud Engineer', 'Security Engineer'];
        $allHard = Skill::where('type', 'hard')->pluck('id')->all();
        $softIds = Skill::where('type', 'soft')->pluck('id')->all();

        $seekers = [];
        for ($i = 0; $i < 60; $i++) {
            if ($i === 0) {
                // Akun demo utama
                $name = 'Achmad Najwa';
                $email = 'najwa@mail.test';
                $target = 'Data Analyst';
            } else {
                $fn = $first[$i % count($first)];
                $ln = $last[($i * 7) % count($last)];
                $name = "{$fn} {$ln}";
                $email = Str::lower($fn . '.' . $ln) . ($i > 29 ? $i : '') . '@mail.test';
                $target = $targetPool[mt_rand(0, count($targetPool) - 1)];
            }
            $job = $jobs[$target];
            $lvl = $job->career_level;
            $exp = $i === 0 ? 0 : match ($lvl) { 'entry' => mt_rand(0, 1), 'junior' => mt_rand(0, 2), 'mid' => mt_rand(2, 4), 'senior' => mt_rand(4, 8), default => mt_rand(6, 10) };
            $field = $fieldOf($target);
            $cityName = $i === 0 ? 'Surabaya' : $pickWeighted($cityWeights);
            $eduName = $i === 0 ? 'S1 Teknik Informatika' : $eduByField[$field][mt_rand(0, count($eduByField[$field]) - 1)];
            $gradYear = (int) $now->year - $exp - ($i === 0 ? 0 : mt_rand(0, 1));

            $user = User::create(['name' => $name, 'email' => $email, 'password' => self::PASSWORD, 'role' => 'seeker',
                'phone' => '0857' . str_pad((string) (4200000 + $i * 13), 8, '0', STR_PAD_LEFT)]);
            $profile = SeekerProfile::create([
                'user_id' => $user->id, 'city_id' => $city[$cityName], 'education_id' => $edu[$eduName],
                'seeker_type' => $exp <= 1 ? 'fresh_graduate' : 'profesional',
                'headline' => $exp <= 1 ? "Fresh graduate · calon {$target}" : "{$target} · {$exp} tahun pengalaman",
                'birth_date' => $now->copy()->subYears(22 + $exp)->subDays(mt_rand(0, 360))->toDateString(),
                'gender' => in_array(explode(' ', $name)[0], $female, true) ? 'P' : 'L',
                'graduation_year' => $gradYear, 'gpa' => round(mt_rand(290, 395) / 100, 2), 'years_experience' => $exp,
                'expected_salary' => (int) (round((4500000 + $exp * 1800000 + mt_rand(0, 6) * 250000) / 250000) * 250000),
                'summary' => "Lulusan {$eduName} yang berminat sebagai {$target}. Terbiasa belajar mandiri, bekerja dalam tim, dan menyelesaikan proyek tepat waktu.",
                'cv_path' => 'cvs/contoh-' . Str::slug($name) . '-' . ($i + 1) . '.pdf',
                'cv_original_name' => 'CV_' . str_replace(' ', '_', $name) . '.pdf',
            ]);

            // Skill: sebagian besar skill posisi target + skill acak + soft skill
            $base = match ($lvl) { 'entry' => 2, 'junior' => 3, 'mid' => 3, 'senior' => 4, default => 4 };
            $sk = [];
            if ($i === 0) {
                // Najwa: kuat di Python/SQL/Pandas, belum punya Power BI & Tableau (memunculkan skill gap)
                $sk = ['Python' => 4, 'SQL' => 4, 'Pandas' => 3, 'Statistika' => 3, 'Excel' => 3, 'Data Visualization' => 2, 'Git' => 3,
                    'Linux' => 2, 'Network Security' => 2, 'Komunikasi' => 3, 'Problem Solving' => 4];
                foreach ($sk as $n => $l) {
                    $sk[$skill[$n]] = $l;
                    unset($sk[$n]);
                }
            } else {
                foreach ($job->skills as $s) {
                    $keep = $s->pivot->type === 'essential' ? mt_rand(1, 100) <= 82 : mt_rand(1, 100) <= 35;
                    if ($keep) {
                        $sk[$s->id] = max(1, min(5, $base + mt_rand(-1, 1)));
                    }
                }
                foreach (array_rand(array_flip($allHard), 2) as $extra) {
                    $sk[$extra] ??= mt_rand(1, 3);
                }
                foreach (array_rand(array_flip($softIds), 2) as $soft) {
                    $sk[$soft] ??= mt_rand(2, 4);
                }
            }
            $profile->skills()->attach(collect($sk)->map(fn ($l) => ['level' => $l])->all());
            $seekers[] = ['user' => $user, 'profile' => $profile, 'skills' => $sk, 'target' => $target];
        }

        // ================= Lamaran =================
        $open = collect($postings)->filter(fn ($p) => $p->status !== 'draft');
        $flows = [
            'dikirim' => ['dikirim'], 'diproses' => ['dikirim', 'diproses'], 'wawancara' => ['dikirim', 'diproses', 'wawancara'],
            'diterima' => ['dikirim', 'diproses', 'wawancara', 'diterima'], 'ditolak' => ['dikirim', 'diproses', 'ditolak'],
            'dibatalkan' => ['dikirim', 'dibatalkan'],
        ];
        $notes = [
            'dikirim' => 'Lamaran dikirim oleh pelamar.', 'diproses' => 'Berkas sedang diproses oleh tim HR.',
            'wawancara' => 'Selamat, Anda lolos ke tahap wawancara.', 'diterima' => 'Selamat! Anda diterima. Tim HR akan menghubungi untuk onboarding.',
            'ditolak' => 'Terima kasih atas minat Anda. Saat ini kualifikasi belum sesuai.', 'dibatalkan' => 'Lamaran dibatalkan oleh pelamar.',
        ];
        $statusPool = ['dikirim', 'dikirim', 'dikirim', 'diproses', 'diproses', 'diproses', 'wawancara', 'wawancara', 'diterima', 'ditolak', 'ditolak', 'dibatalkan'];

        foreach ($seekers as $k => $s) {
            // Skor kecocokan sederhana (proporsi skill wajib yang dimiliki) untuk memilih lowongan yang dilamar
            $scored = $open->map(function ($p) use ($s) {
                $req = $p->skills->where('pivot.is_required', true);
                $have = $req->filter(fn ($x) => isset($s['skills'][$x->id]))->count();

                return ['p' => $p, 'score' => $req->count() ? $have / $req->count() + ($p->category->name === $s['target'] ? 0.5 : 0) : 0];
            })->sortByDesc('score')->values();

            $count = $k === 0 ? 4 : mt_rand(1, 4);
            $chosen = $scored->take(8)->shuffle()->take($count);
            foreach ($chosen as $j => $row) {
                /** @var JobPosting $p */
                $p = $row['p'];
                $status = $k === 0 ? ['wawancara', 'diproses', 'dikirim', 'ditolak'][$j] : $statusPool[mt_rand(0, count($statusPool) - 1)];
                if ($p->status === 'closed' && $status === 'dikirim') {
                    $status = 'ditolak';
                }
                $applied = Carbon::parse($p->posted_at ?? $now)->addDays(mt_rand(0, 3))->setTime(mt_rand(8, 20), mt_rand(0, 59));
                if ($applied->gt($now)) {
                    $applied = $now->copy()->subHours(mt_rand(2, 30));
                }

                $app = Application::create([
                    'code' => 'JC-' . $applied->format('ymd') . '-' . strtoupper(substr(md5($k . '-' . $p->id), 0, 5)),
                    'seeker_profile_id' => $s['profile']->id, 'job_posting_id' => $p->id, 'status' => $status, 'applied_at' => $applied,
                    'cover_letter' => "Dengan hormat,\n\nSaya {$s['user']->name} ingin melamar posisi {$p->title} di {$p->company->name}. Saya yakin keahlian yang saya miliki sesuai dengan kebutuhan posisi ini.\n\nHormat saya,\n{$s['user']->name}",
                    'note' => in_array($status, ['dikirim', 'dibatalkan'], true) ? null : $notes[$status],
                    'cv_path' => $s['profile']->cv_path, 'cv_original_name' => $s['profile']->cv_original_name,
                    'interview_at' => $status === 'wawancara' ? $now->copy()->addDays(mt_rand(1, 6))->setTime(mt_rand(9, 15), 0) : null,
                    'interview_location' => $status === 'wawancara' ? ($p->work_mode === 'remote' ? 'Google Meet (tautan dikirim via email)' : "Kantor {$p->company->name}") : null,
                ]);

                $t = $applied->copy();
                foreach ($flows[$status] as $n => $st) {
                    if ($n > 0) {
                        $t = $t->copy()->addHours(mt_rand(6, 40));
                        if ($t->gt($now)) {
                            $t = $now->copy()->subMinutes(15 * (count($flows[$status]) - $n));
                        }
                    }
                    $by = in_array($st, ['dikirim', 'dibatalkan'], true) ? $s['user']->id : $p->company->user_id;
                    $app->histories()->create(['status' => $st, 'note' => $notes[$st], 'changed_by' => $by, 'created_at' => $t]);
                }
                $app->forceFill(['created_at' => $applied, 'updated_at' => $t])->saveQuietly();

                UserNotification::create([
                    'user_id' => $p->company->user_id, 'type' => 'application', 'title' => 'Lamaran baru masuk',
                    'message' => "{$s['user']->name} melamar posisi {$p->title}.", 'url' => '/perusahaan/lamaran/' . $app->id,
                    'read_at' => $applied->diffInDays($now) > 2 ? $applied : null, 'created_at' => $applied, 'updated_at' => $applied,
                ]);
                if (! in_array($status, ['dikirim', 'dibatalkan'], true)) {
                    UserNotification::create([
                        'user_id' => $s['user']->id, 'type' => match ($status) { 'diterima' => 'success', 'ditolak' => 'danger', default => 'info' },
                        'title' => 'Status lamaran diperbarui',
                        'message' => "Status lamaran Anda untuk {$p->title} di {$p->company->name} kini: {$app->statusLabel()}.",
                        'url' => '/pencari-kerja/lamaran/' . $app->id, 'read_at' => $j % 2 ? $t : null, 'created_at' => $t, 'updated_at' => $t,
                    ]);
                }
            }

            // Lowongan tersimpan
            foreach ($scored->slice(8, 2) as $row) {
                $s['user']->savedJobs()->syncWithoutDetaching([$row['p']->id]);
            }
        }

        UserNotification::create([
            'user_id' => $admin->id, 'type' => 'warning', 'title' => 'Perusahaan menunggu verifikasi',
            'message' => '2 perusahaan baru menunggu verifikasi.', 'url' => '/admin/perusahaan?status=pending',
        ]);

        $this->call(SampleFilesSeeder::class);

        $this->command?->info('Seeder selesai. Jalankan "php artisan graph:sync" untuk menyalin data ke Neo4j.');
    }
}
