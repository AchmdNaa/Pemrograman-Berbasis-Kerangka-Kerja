<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\SeekerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Membuat ulang file contoh (CV PDF & logo perusahaan) sesuai path di database.
 * Jalankan setelah impor database.sql:  php artisan db:seed --class=SampleFilesSeeder
 */
class SampleFilesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SeekerProfile::with(['user', 'city', 'education', 'skills'])->whereNotNull('cv_path')->get() as $p) {
            if (Storage::disk('local')->exists($p->cv_path)) {
                continue;
            }
            Storage::disk('local')->put($p->cv_path, SamplePdf::make([
                "Curriculum Vitae - {$p->user->name}", (string) $p->headline, "Email: {$p->user->email}",
                "Domisili: {$p->city?->name}", "Pendidikan: {$p->education?->name} (lulus {$p->graduation_year}, IPK {$p->gpa})",
                "Pengalaman: {$p->years_experience} tahun",
                'Keahlian: ' . $p->skills->map(fn ($s) => "{$s->name} ({$s->pivot->level}/5)")->implode(', '), '', (string) $p->summary,
            ]));
        }

        foreach (Company::whereNotNull('logo')->get() as $c) {
            $src = database_path('seeders/assets/' . $c->logo);
            if (! Storage::disk('public')->exists($c->logo) && is_file($src)) {
                Storage::disk('public')->put($c->logo, file_get_contents($src));
            }
        }
    }
}
