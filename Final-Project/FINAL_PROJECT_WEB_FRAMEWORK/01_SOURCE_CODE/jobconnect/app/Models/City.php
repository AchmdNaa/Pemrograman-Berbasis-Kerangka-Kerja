<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = ['name', 'province', 'island'];

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function seekers(): HasMany
    {
        return $this->hasMany(SeekerProfile::class);
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
}
