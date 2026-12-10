<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Data master (dikelola admin): industri, kota, pendidikan, kategori pekerjaan,
 * skill + prasyarat, kursus, sertifikasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industries', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->string('sector', 100);                  // mis. Teknologi, Keuangan, Jasa
            $t->timestamps();
        });

        Schema::create('cities', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->string('province', 100);
            $t->string('island', 50);
            $t->timestamps();
        });

        Schema::create('educations', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();          // mis. S1 Teknik Informatika
            $t->enum('level', ['SMA/SMK', 'D3', 'D4', 'S1', 'S2', 'S3']);
            $t->timestamps();
        });

        // Kategori pekerjaan = posisi/jabatan (node :Pekerjaan di Neo4j)
        Schema::create('job_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->string('slug', 120)->unique();
            $t->enum('career_level', ['entry', 'junior', 'mid', 'senior', 'lead']);
            $t->text('description')->nullable();
            $t->string('icon', 40)->default('briefcase');
            // Referensi data riil: okupasi ESCO v1.2.1 + O*NET-SOC 31.0
            $t->string('esco_uri', 120)->nullable();
            $t->enum('esco_match', ['exact', 'close'])->nullable();   // okupasi ESCO padanan langsung / mendekati
            $t->string('isco_code', 20)->nullable();
            $t->string('onet_soc', 40)->nullable();
            $t->unsignedTinyInteger('job_zone')->nullable();
            $t->timestamps();
        });

        Schema::create('skills', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->enum('type', ['hard', 'soft']);
            // Sub-kategori hard skill -> sublabel Neo4j (:Programming, :DataAnalytics, :Cloud, :Security)
            $t->enum('category', ['programming', 'data_analytics', 'cloud', 'security', 'soft']);
            $t->text('description')->nullable();
            // Referensi data riil: konsep skill ESCO + contoh teknologi O*NET (Hot Technology / In Demand)
            $t->string('esco_uri', 120)->nullable();
            $t->enum('esco_match', ['exact', 'broader', 'none'])->default('none'); // konsep ESCO sama / lebih umum / tidak ada
            $t->string('onet_example', 100)->nullable();
            $t->unsignedSmallInteger('demand_score')->default(0);  // jumlah okupasi O*NET yang memakai teknologi ini
            $t->unsignedTinyInteger('demand_pct')->default(0);     // persentil permintaan global 0–100
            $t->timestamps();
        });

        // Skill A membutuhkan skill B lebih dulu (B prasyarat dari A)
        Schema::create('skill_prerequisites', function (Blueprint $t) {
            $t->id();
            $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $t->foreignId('prerequisite_id')->constrained('skills')->cascadeOnDelete();
            $t->string('source', 20)->default('kurasi');          // kurasi | O*NET
            $t->decimal('support', 3, 2)->nullable();              // P(prasyarat | skill) dari ko-okurensi O*NET
            $t->timestamps();
            $t->unique(['skill_id', 'prerequisite_id']);
        });

        Schema::create('job_category_skill', function (Blueprint $t) {
            $t->id();
            $t->foreignId('job_category_id')->constrained()->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $t->enum('type', ['essential', 'optional'])->default('essential');
            $t->string('source', 20)->default('kurasi');          // ESCO | O*NET | ESCO+O*NET | kurasi
            $t->text('evidence')->nullable();                      // kutipan bukti dari sumber data
            $t->timestamps();
            $t->unique(['job_category_id', 'skill_id']);
        });

        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150)->unique();
            $t->string('provider', 100);
            $t->enum('type', ['online', 'bootcamp']);
            $t->unsignedInteger('price');               // rupiah, 0 = gratis
            $t->unsignedSmallInteger('duration_hours');
            $t->decimal('rating', 2, 1)->default(0);
            $t->string('url')->nullable();
            $t->timestamps();
        });

        Schema::create('course_skill', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('result_level');    // level skill setelah lulus kursus (1–5)
            $t->timestamps();
            $t->unique(['course_id', 'skill_id']);
        });

        Schema::create('certifications', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150)->unique();
            $t->string('issuer', 100);
            $t->unsignedTinyInteger('validity_years')->nullable(); // null = seumur hidup
            $t->timestamps();
        });

        Schema::create('certification_skill', function (Blueprint $t) {
            $t->id();
            $t->foreignId('certification_id')->constrained()->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['certification_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        foreach (['certification_skill', 'certifications', 'course_skill', 'courses', 'job_category_skill',
                  'skill_prerequisites', 'skills', 'job_categories', 'educations', 'cities', 'industries'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
