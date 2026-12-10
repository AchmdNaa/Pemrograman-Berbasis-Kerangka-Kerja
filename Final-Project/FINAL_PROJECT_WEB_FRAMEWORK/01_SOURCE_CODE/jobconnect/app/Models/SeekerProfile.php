<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeekerProfile extends Model
{
    public const TYPES = ['fresh_graduate' => 'Fresh Graduate', 'profesional' => 'Profesional'];

    protected $fillable = [
        'user_id', 'city_id', 'education_id', 'seeker_type', 'headline', 'birth_date', 'gender',
        'graduation_year', 'gpa', 'years_experience', 'expected_salary', 'summary', 'cv_path', 'cv_original_name',
    ];

    protected function casts(): array
    {
        return [
            'birth_date'       => 'date',
            'gpa'              => 'float',
            'years_experience' => 'integer',
            'expected_salary'  => 'integer',
            'graduation_year'  => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function education(): BelongsTo
    {
        return $this->belongsTo(Education::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'seeker_skill')->withPivot('level')->withTimestamps()
            ->orderByPivot('level', 'desc');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->seeker_type] ?? $this->seeker_type;
    }

    /** Persentase kelengkapan profil (dipakai di dashboard). */
    public function completeness(): int
    {
        $checks = [
            filled($this->headline), filled($this->city_id), filled($this->education_id), filled($this->birth_date),
            filled($this->graduation_year), filled($this->summary), filled($this->cv_path),
            $this->relationLoaded('skills') ? $this->skills->count() >= 3 : $this->skills()->count() >= 3,
        ];

        return (int) round(collect($checks)->filter()->count() / count($checks) * 100);
    }
}
