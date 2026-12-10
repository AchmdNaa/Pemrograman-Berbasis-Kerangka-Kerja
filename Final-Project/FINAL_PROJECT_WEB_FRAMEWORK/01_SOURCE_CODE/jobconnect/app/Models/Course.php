<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    public const TYPES = ['online' => 'Online', 'bootcamp' => 'Bootcamp'];

    protected $fillable = ['name', 'provider', 'type', 'price', 'duration_hours', 'rating', 'url'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'duration_hours' => 'integer', 'rating' => 'float'];
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->withPivot('result_level')->withTimestamps();
    }
}
