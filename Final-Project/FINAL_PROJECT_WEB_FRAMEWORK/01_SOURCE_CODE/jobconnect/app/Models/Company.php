<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Company extends Model
{
    public const SIZES = ['startup' => 'Startup', 'korporasi' => 'Korporasi'];

    protected $fillable = [
        'user_id', 'industry_id', 'city_id', 'name', 'slug', 'size', 'employee_range', 'founded_year',
        'address', 'website', 'description', 'logo', 'verified', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified' => 'boolean', 'verified_at' => 'datetime', 'founded_year' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, JobPosting::class);
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    public function initials(): string
    {
        return collect(explode(' ', preg_replace('/^(PT|CV)\s+/i', '', $this->name)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    }

    public function sizeLabel(): string
    {
        return self::SIZES[$this->size] ?? $this->size;
    }
}
