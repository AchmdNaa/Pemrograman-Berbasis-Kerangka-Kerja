<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    public const TYPES = ['hard' => 'Hard skill', 'soft' => 'Soft skill'];

    public const CATEGORIES = [
        'programming'    => 'Programming',
        'data_analytics' => 'Data & Analytics',
        'cloud'          => 'Cloud & DevOps',
        'security'       => 'Keamanan Siber',
        'soft'           => 'Soft skill',
    ];

    public const LEVELS = [1 => 'Dasar', 2 => 'Pemula', 3 => 'Menengah', 4 => 'Mahir', 5 => 'Ahli'];

    protected $fillable = ['name', 'type', 'category', 'description', 'esco_uri', 'esco_match', 'onet_example', 'demand_score', 'demand_pct'];

    /** Skill yang harus dikuasai sebelum skill ini. */
    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'skill_prerequisites', 'skill_id', 'prerequisite_id')->withPivot('source', 'support')->withTimestamps();
    }

    /** Skill lanjutan yang membutuhkan skill ini. */
    public function nextSkills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'skill_prerequisites', 'prerequisite_id', 'skill_id')->withPivot('source', 'support');
    }

    public function jobCategories(): BelongsToMany
    {
        return $this->belongsToMany(JobCategory::class)->withPivot('type', 'source', 'evidence');
    }

    public function jobPostings(): BelongsToMany
    {
        return $this->belongsToMany(JobPosting::class)->withPivot('is_required', 'min_level');
    }

    public function seekers(): BelongsToMany
    {
        return $this->belongsToMany(SeekerProfile::class, 'seeker_skill')->withPivot('level');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class)->withPivot('result_level');
    }

    public function certifications(): BelongsToMany
    {
        return $this->belongsToMany(Certification::class);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
