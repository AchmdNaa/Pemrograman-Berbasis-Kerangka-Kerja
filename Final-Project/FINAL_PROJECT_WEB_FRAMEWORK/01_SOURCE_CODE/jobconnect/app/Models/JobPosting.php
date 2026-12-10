<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    public const TYPES = [
        'full_time'  => 'Penuh Waktu',
        'part_time'  => 'Paruh Waktu',
        'contract'   => 'Kontrak',
        'internship' => 'Magang',
        'freelance'  => 'Freelance',
    ];

    public const MODES = ['onsite' => 'Di Kantor', 'remote' => 'Remote', 'hybrid' => 'Hybrid'];

    public const STATUSES = ['draft' => 'Draf', 'open' => 'Dibuka', 'closed' => 'Ditutup'];

    protected $fillable = [
        'company_id', 'job_category_id', 'city_id', 'title', 'slug', 'work_type', 'work_mode',
        'salary_min', 'salary_max', 'min_experience', 'quota', 'description', 'requirements',
        'posted_at', 'deadline', 'status', 'views',
    ];

    protected function casts(): array
    {
        return [
            'posted_at'      => 'date',
            'deadline'       => 'date',
            'salary_min'     => 'integer',
            'salary_max'     => 'integer',
            'min_experience' => 'integer',
            'quota'          => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->withPivot('is_required', 'min_level')->withTimestamps()
            ->orderByPivot('is_required', 'desc');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_jobs')->withTimestamps();
    }

    /** Lowongan publik: dibuka, belum lewat batas, perusahaan terverifikasi. */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'open')
            ->whereDate('deadline', '>=', today())
            ->whereHas('company', fn ($c) => $c->where('verified', true));
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['q'] ?? null, fn ($q, $kw) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$kw}%")
                ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$kw}%"))
                ->orWhereHas('skills', fn ($s) => $s->where('name', 'like', "%{$kw}%"))))
            ->when($f['city'] ?? null, fn ($q, $v) => $q->where('city_id', $v))
            ->when($f['category'] ?? null, fn ($q, $v) => $q->whereHas('category', fn ($c) => $c->where('slug', $v)))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('work_type', $v))
            ->when($f['mode'] ?? null, fn ($q, $v) => $q->where('work_mode', $v))
            ->when($f['salary'] ?? null, fn ($q, $v) => $q->where('salary_max', '>=', (int) $v));
    }

    public function isAcceptingApplications(): bool
    {
        return $this->status === 'open'
            && $this->deadline->endOfDay()->isFuture()
            && (bool) $this->company?->verified;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->work_type] ?? $this->work_type;
    }

    public function modeLabel(): string
    {
        return self::MODES[$this->work_mode] ?? $this->work_mode;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function salaryRange(): string
    {
        if (! $this->salary_min && ! $this->salary_max) {
            return 'Gaji dirahasiakan';
        }
        if ($this->salary_min && $this->salary_max) {
            return rupiah($this->salary_min) . ' – ' . rupiah($this->salary_max);
        }

        return $this->salary_min ? 'Mulai ' . rupiah($this->salary_min) : 'Hingga ' . rupiah($this->salary_max);
    }

    public function experienceLabel(): string
    {
        return $this->min_experience ? "Min. {$this->min_experience} tahun" : 'Fresh graduate dipersilakan';
    }
}
