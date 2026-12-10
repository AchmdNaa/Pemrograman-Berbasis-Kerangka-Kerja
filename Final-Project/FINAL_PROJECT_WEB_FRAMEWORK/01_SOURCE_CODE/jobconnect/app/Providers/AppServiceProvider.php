<?php

namespace App\Providers;

use App\Models;
use App\Observers\GraphObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Rate limiter terpisah per fitur (kunci = nama fitur + IP), mencegah brute force & spam akun
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(30)->by('login|' . $r->ip()));
        RateLimiter::for('register', fn (Request $r) => Limit::perMinute(10)->by('register|' . $r->ip()));

        // B1: sinkron otomatis MySQL → Neo4j saat data berubah
        foreach ([Models\Industry::class, Models\City::class, Models\Education::class, Models\Skill::class, Models\JobCategory::class,
                  Models\Course::class, Models\Certification::class, Models\Company::class, Models\JobPosting::class,
                  Models\SeekerProfile::class, Models\Application::class, Models\User::class] as $model) {
            $model::observe(GraphObserver::class);
        }
    }
}
