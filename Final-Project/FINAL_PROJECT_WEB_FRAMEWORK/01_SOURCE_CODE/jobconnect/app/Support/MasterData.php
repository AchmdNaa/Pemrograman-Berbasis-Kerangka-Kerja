<?php

namespace App\Support;

use App\Models\Certification;
use App\Models\City;
use App\Models\Course;
use App\Models\Education;
use App\Models\Industry;
use App\Models\JobCategory;
use App\Models\Skill;
use Illuminate\Support\Str;

/**
 * Konfigurasi 7 data master (A3). Dipakai oleh MasterDataController (CRUD generik),
 * MasterDataRequest (validasi), dan view admin/master.
 *
 * fields : kolom yang diisi di form (type, label, rules, options)
 * columns: kolom yang tampil di tabel daftar
 * counts : relasi yang dihitung untuk tabel & penjaga hapus (guard)
 * pivot  : relasi many-to-many yang diedit di form (mis. skill + level)
 */
class MasterData
{
    public static function all(): array
    {
        $levels = array_combine(range(1, 5), array_map(fn ($l) => "{$l} – " . Skill::LEVELS[$l], range(1, 5)));

        return [
            'industri' => [
                'label' => 'Industri', 'icon' => 'buildings', 'model' => Industry::class,
                'fields' => [
                    'name'   => ['type' => 'text', 'label' => 'Nama industri', 'rules' => ['required', 'string', 'min:2', 'max:100', 'unique:industries,name,{id}']],
                    'sector' => ['type' => 'text', 'label' => 'Sektor', 'rules' => ['required', 'string', 'max:100'], 'hint' => 'mis. Teknologi, Keuangan, Jasa'],
                ],
                'columns' => ['name' => 'Nama', 'sector' => 'Sektor'],
                'counts' => ['companies' => 'Perusahaan'], 'search' => ['name', 'sector'],
            ],
            'kota' => [
                'label' => 'Kota', 'icon' => 'geo-alt', 'model' => City::class,
                'fields' => [
                    'name'     => ['type' => 'text', 'label' => 'Nama kota', 'rules' => ['required', 'string', 'min:2', 'max:100', 'unique:cities,name,{id}']],
                    'province' => ['type' => 'text', 'label' => 'Provinsi', 'rules' => ['required', 'string', 'max:100']],
                    'island'   => ['type' => 'select', 'label' => 'Pulau', 'options' => array_combine($i = ['Jawa', 'Sumatera', 'Kalimantan', 'Sulawesi', 'Bali', 'Nusa Tenggara', 'Maluku', 'Papua'], $i),
                                   'rules' => ['required', 'in:Jawa,Sumatera,Kalimantan,Sulawesi,Bali,Nusa Tenggara,Maluku,Papua']],
                ],
                'columns' => ['name' => 'Nama', 'province' => 'Provinsi', 'island' => 'Pulau'],
                'counts' => ['jobPostings' => 'Lowongan', 'seekers' => 'Pencari kerja', 'companies' => 'Perusahaan'], 'search' => ['name', 'province'],
            ],
            'pendidikan' => [
                'label' => 'Pendidikan', 'icon' => 'mortarboard', 'model' => Education::class,
                'fields' => [
                    'name'  => ['type' => 'text', 'label' => 'Nama pendidikan', 'rules' => ['required', 'string', 'min:2', 'max:100', 'unique:educations,name,{id}'], 'hint' => 'mis. S1 Teknik Informatika'],
                    'level' => ['type' => 'select', 'label' => 'Jenjang', 'options' => array_combine(Education::LEVELS, Education::LEVELS), 'rules' => ['required', 'in:' . implode(',', Education::LEVELS)]],
                ],
                'columns' => ['name' => 'Nama', 'level' => 'Jenjang'],
                'counts' => ['seekers' => 'Pencari kerja'], 'search' => ['name'],
            ],
            'kategori-pekerjaan' => [
                'label' => 'Kategori Pekerjaan', 'icon' => 'briefcase', 'model' => JobCategory::class,
                'fields' => [
                    'name'         => ['type' => 'text', 'label' => 'Nama posisi', 'rules' => ['required', 'string', 'min:3', 'max:100', 'unique:job_categories,name,{id}']],
                    'career_level' => ['type' => 'select', 'label' => 'Level karier', 'options' => JobCategory::LEVELS, 'rules' => ['required', 'in:' . implode(',', array_keys(JobCategory::LEVELS))]],
                    'icon'         => ['type' => 'text', 'label' => 'Ikon (Bootstrap Icons)', 'rules' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9-]+$/'], 'hint' => 'mis. code-slash, bar-chart-line'],
                    'description'  => ['type' => 'textarea', 'label' => 'Deskripsi', 'rules' => ['nullable', 'string', 'max:1000']],
                ],
                'columns' => ['name' => 'Posisi', 'career_level' => 'Level', 'isco_code' => 'ISCO-08', 'onet_soc' => 'O*NET-SOC'],
                'counts' => ['jobPostings' => 'Lowongan', 'skills' => 'Skill'], 'guard' => ['jobPostings'], 'search' => ['name'],
                'slug' => true,
                'pivot' => ['relation' => 'skills', 'table' => 'skills', 'label' => 'Skill yang dibutuhkan', 'options' => fn () => Skill::orderBy('name')->pluck('name', 'id'),
                    'extra' => ['type' => ['label' => 'Jenis', 'options' => ['essential' => 'Essential (inti)', 'optional' => 'Optional'], 'rules' => ['required', 'in:essential,optional'], 'default' => 'essential']]],
            ],
            'skill' => [
                'label' => 'Skill', 'icon' => 'lightning', 'model' => Skill::class,
                'fields' => [
                    'name'        => ['type' => 'text', 'label' => 'Nama skill', 'rules' => ['required', 'string', 'min:1', 'max:100', 'unique:skills,name,{id}']],
                    'type'        => ['type' => 'select', 'label' => 'Tipe', 'options' => Skill::TYPES, 'rules' => ['required', 'in:hard,soft']],
                    'category'    => ['type' => 'select', 'label' => 'Kategori', 'options' => Skill::CATEGORIES, 'rules' => ['required', 'in:' . implode(',', array_keys(Skill::CATEGORIES))]],
                    'description' => ['type' => 'textarea', 'label' => 'Deskripsi', 'rules' => ['nullable', 'string', 'max:1000']],
                ],
                'columns' => ['name' => 'Skill', 'type' => 'Tipe', 'category' => 'Kategori', 'esco_match' => 'ESCO', 'demand_pct' => 'Permintaan global (P)'],
                'counts' => ['jobPostings' => 'Lowongan', 'seekers' => 'Pencari kerja'], 'guard' => ['jobPostings', 'seekers'], 'search' => ['name'],
                'pivot' => ['relation' => 'prerequisites', 'table' => 'skills', 'label' => 'Skill prasyarat', 'self' => true, 'options' => fn () => Skill::orderBy('name')->pluck('name', 'id')],
                'consistency' => true, // soft skill harus berkategori soft, hard skill tidak boleh
            ],
            'kursus' => [
                'label' => 'Kursus', 'icon' => 'journal-code', 'model' => Course::class,
                'fields' => [
                    'name'           => ['type' => 'text', 'label' => 'Nama kursus', 'rules' => ['required', 'string', 'min:3', 'max:150', 'unique:courses,name,{id}']],
                    'provider'       => ['type' => 'text', 'label' => 'Penyedia', 'rules' => ['required', 'string', 'max:100']],
                    'type'           => ['type' => 'select', 'label' => 'Tipe', 'options' => Course::TYPES, 'rules' => ['required', 'in:online,bootcamp']],
                    'price'          => ['type' => 'money', 'label' => 'Harga (Rp)', 'rules' => ['required', 'integer', 'min:0', 'max:100000000'], 'hint' => 'Isi 0 untuk kursus gratis'],
                    'duration_hours' => ['type' => 'number', 'label' => 'Durasi (jam)', 'rules' => ['required', 'integer', 'min:1', 'max:2000']],
                    'rating'         => ['type' => 'number', 'step' => '0.1', 'label' => 'Rating (0–5)', 'rules' => ['required', 'numeric', 'between:0,5']],
                    'url'            => ['type' => 'url', 'label' => 'Tautan', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                ],
                'columns' => ['name' => 'Kursus', 'provider' => 'Penyedia', 'type' => 'Tipe', 'price' => 'Harga', 'rating' => 'Rating'],
                'counts' => ['skills' => 'Skill'], 'search' => ['name', 'provider'],
                'pivot' => ['relation' => 'skills', 'table' => 'skills', 'label' => 'Skill yang diajarkan', 'options' => fn () => Skill::orderBy('name')->pluck('name', 'id'),
                    'extra' => ['result_level' => ['label' => 'Level hasil', 'options' => $levels, 'rules' => ['required', 'integer', 'between:1,5'], 'default' => 3]]],
            ],
            'sertifikasi' => [
                'label' => 'Sertifikasi', 'icon' => 'patch-check', 'model' => Certification::class,
                'fields' => [
                    'name'           => ['type' => 'text', 'label' => 'Nama sertifikasi', 'rules' => ['required', 'string', 'min:3', 'max:150', 'unique:certifications,name,{id}']],
                    'issuer'         => ['type' => 'text', 'label' => 'Penerbit', 'rules' => ['required', 'string', 'max:100']],
                    'validity_years' => ['type' => 'number', 'label' => 'Masa berlaku (tahun)', 'rules' => ['nullable', 'integer', 'min:1', 'max:20'], 'hint' => 'Kosongkan jika berlaku seumur hidup'],
                ],
                'columns' => ['name' => 'Sertifikasi', 'issuer' => 'Penerbit', 'validity_years' => 'Berlaku (th)'],
                'counts' => ['skills' => 'Skill'], 'search' => ['name', 'issuer'],
                'pivot' => ['relation' => 'skills', 'table' => 'skills', 'label' => 'Skill yang divalidasi', 'options' => fn () => Skill::orderBy('name')->pluck('name', 'id')],
            ],
        ];
    }

    public static function get(?string $key): array
    {
        $all = self::all();
        abort_unless($key && isset($all[$key]), 404);

        return $all[$key] + ['key' => $key];
    }

    public static function slug(string $name): string
    {
        return Str::slug($name);
    }
}
