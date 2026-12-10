<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('industry_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 150);
            $t->string('slug', 170)->unique();
            $t->enum('size', ['startup', 'korporasi'])->default('startup'); // sublabel Neo4j
            $t->string('employee_range', 20)->nullable();
            $t->unsignedSmallInteger('founded_year')->nullable();
            $t->string('address')->nullable();
            $t->string('website')->nullable();
            $t->text('description')->nullable();
            $t->string('logo')->nullable();
            $t->boolean('verified')->default(false);    // perusahaan belum terverifikasi tidak bisa membuka lowongan
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });

        Schema::create('job_postings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('job_category_id')->constrained()->restrictOnDelete();
            $t->foreignId('city_id')->constrained()->restrictOnDelete();
            $t->string('title', 150);
            $t->string('slug', 190)->unique();
            $t->enum('work_type', ['full_time', 'part_time', 'contract', 'internship', 'freelance']);
            $t->enum('work_mode', ['onsite', 'remote', 'hybrid'])->default('onsite');
            $t->unsignedInteger('salary_min')->nullable();
            $t->unsignedInteger('salary_max')->nullable();
            $t->unsignedTinyInteger('min_experience')->default(0); // tahun
            $t->unsignedSmallInteger('quota')->default(1);
            $t->text('description');
            $t->text('requirements')->nullable();
            $t->date('posted_at')->nullable();          // diisi saat pertama kali dibuka
            $t->date('deadline');
            $t->enum('status', ['draft', 'open', 'closed'])->default('draft');
            $t->unsignedInteger('views')->default(0);
            $t->timestamps();
            $t->index(['status', 'deadline']);
        });

        // Skill yang dibutuhkan lowongan: wajib/opsional + level minimum
        Schema::create('job_posting_skill', function (Blueprint $t) {
            $t->id();
            $t->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
            $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $t->boolean('is_required')->default(true);
            $t->unsignedTinyInteger('min_level')->default(1); // 1–5
            $t->timestamps();
            $t->unique(['job_posting_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posting_skill');
        Schema::dropIfExists('job_postings');
        Schema::dropIfExists('companies');
    }
};
