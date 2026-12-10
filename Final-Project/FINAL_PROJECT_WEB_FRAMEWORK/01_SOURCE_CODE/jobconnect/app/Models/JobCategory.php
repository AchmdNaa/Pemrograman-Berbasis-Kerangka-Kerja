<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Kategori pekerjaan = posisi/jabatan, mis. "Data Analyst" (node :Pekerjaan). */
class JobCategory extends Model
{
    public const LEVELS = [
        'entry'  => 'Entry level',
        'junior' => 'Junior',
        'mid'    => 'Middle',
        'senior' => 'Senior',
        'lead'   => 'Lead / Manager',
    ];

    protected $fillable = ['name', 'slug', 'career_level', 'description', 'icon', 'esco_uri', 'esco_match', 'isco_code', 'onet_soc', 'job_zone'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->withPivot('type', 'source', 'evidence')->withTimestamps();
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function levelLabel(): string
    {
        return self::LEVELS[$this->career_level] ?? $this->career_level;
    }
}
