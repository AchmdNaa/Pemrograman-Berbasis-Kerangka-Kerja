<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Education extends Model
{
    public const LEVELS = ['SMA/SMK', 'D3', 'D4', 'S1', 'S2', 'S3'];

    protected $table = 'educations';

    protected $fillable = ['name', 'level'];

    public function seekers(): HasMany
    {
        return $this->hasMany(SeekerProfile::class);
    }
}
