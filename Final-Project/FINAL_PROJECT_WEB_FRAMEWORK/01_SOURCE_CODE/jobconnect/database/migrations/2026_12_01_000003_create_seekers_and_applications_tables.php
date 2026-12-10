<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seeker_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('education_id')->nullable()->constrained('educations')->nullOnDelete();
            $t->enum('seeker_type', ['fresh_graduate', 'profesional'])->default('fresh_graduate'); // sublabel Neo4j
            $t->string('headline', 150)->nullable();
            $t->date('birth_date')->nullable();
            $t->enum('gender', ['L', 'P'])->nullable();
            $t->unsignedSmallInteger('graduation_year')->nullable();
            $t->decimal('gpa', 3, 2)->nullable();       // IPK 0.00–4.00
            $t->unsignedTinyInteger('years_experience')->default(0);
            $t->unsignedInteger('expected_salary')->nullable();
            $t->text('summary')->nullable();
            $t->string('cv_path')->nullable();          // disk privat
            $t->string('cv_original_name')->nullable();
            $t->timestamps();
        });

        Schema::create('seeker_skill', function (Blueprint $t) {
            $t->id();
            $t->foreignId('seeker_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('level');           // 1 = dasar … 5 = ahli
            $t->timestamps();
            $t->unique(['seeker_profile_id', 'skill_id']);
        });

        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->foreignId('seeker_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
            $t->enum('status', ['dikirim', 'diproses', 'wawancara', 'diterima', 'ditolak', 'dibatalkan'])->default('dikirim');
            $t->timestamp('applied_at')->useCurrent();
            $t->text('cover_letter')->nullable();
            $t->text('note')->nullable();               // catatan terakhir dari perusahaan
            $t->string('cv_path');                      // salinan path CV saat melamar
            $t->string('cv_original_name')->nullable();
            $t->dateTime('interview_at')->nullable();
            $t->string('interview_location')->nullable();
            $t->timestamps();
            $t->unique(['seeker_profile_id', 'job_posting_id']); // satu lowongan hanya bisa dilamar sekali
            $t->index('status');
        });

        // ---- Tabel pendukung (di luar 18 tabel PRD) ----
        Schema::create('application_status_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('application_id')->constrained()->cascadeOnDelete();
            $t->enum('status', ['dikirim', 'diproses', 'wawancara', 'diterima', 'ditolak', 'dibatalkan']);
            $t->text('note')->nullable();
            $t->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('saved_jobs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'job_posting_id']);
        });

        Schema::create('user_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type', 30)->default('info');
            $t->string('title', 150);
            $t->text('message');
            $t->string('url')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        foreach (['user_notifications', 'saved_jobs', 'application_status_histories', 'applications', 'seeker_skill', 'seeker_profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
