<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobSearchRequest;
use App\Models\Application;
use App\Models\City;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobPosting;
use App\Services\Graph\GraphQueries;
use App\Services\Graph\Neo4jClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'latest'     => JobPosting::published()->with(['company', 'category', 'city'])->latest('posted_at')->latest('id')->take(6)->get(),
            'categories' => JobCategory::withCount(['jobPostings' => fn ($q) => $q->published()])->orderByDesc('job_postings_count')->take(8)->get(),
            'companies'  => Company::where('verified', true)->with('industry', 'city')->withCount(['jobPostings' => fn ($q) => $q->published()])->orderByDesc('job_postings_count')->take(6)->get(),
            'cities'     => City::orderBy('name')->pluck('name', 'id'),
            'stats'      => [
                'vacancies'    => JobPosting::published()->count(),
                'companies'    => Company::where('verified', true)->count(),
                'applications' => Application::count(),
                'accepted'     => Application::where('status', 'diterima')->count(),
            ],
        ]);
    }

    public function jobs(JobSearchRequest $request): View
    {
        $filters = $request->validated();
        $query = JobPosting::published()->filter($filters)->with(['company', 'category', 'city']);
        match ($filters['sort'] ?? 'latest') {
            'salary'   => $query->orderByDesc('salary_max'),
            'deadline' => $query->orderBy('deadline'),
            default    => $query->latest('posted_at')->latest('id'),
        };

        $user = $request->user();

        return view('public.jobs', [
            'vacancies'  => $query->paginate(9)->withQueryString(),
            'categories' => JobCategory::orderBy('name')->get(['name', 'slug']),
            'cities'     => City::orderBy('name')->pluck('name', 'id'),
            'filters'    => $filters,
            'savedIds'   => $user?->isSeeker() ? $user->savedJobs()->pluck('job_postings.id')->all() : [],
        ]);
    }

    public function job(Request $request, JobPosting $posting, Neo4jClient $neo, GraphQueries $graph): View
    {
        $posting->load(['company.industry', 'company.city', 'category', 'city', 'skills']);
        $isPublic = $posting->isAcceptingApplications();
        $user = $request->user();
        $profile = $user?->isSeeker() ? $user->seekerProfile : null;
        $hasApplied = $profile ? $posting->applications()->where('seeker_profile_id', $profile->id)->first() : null;

        $visible = $isPublic || $hasApplied || Gate::allows('preview', $posting)
            || ($posting->status !== 'draft' && $posting->company->verified);
        abort_unless($visible, 404);

        if ($isPublic && ! $user?->isCompany()) {
            $posting->increment('views');
        }

        // B2: persen kecocokan dari Neo4j (hanya untuk pencari kerja)
        $match = null;
        $matchError = null;
        if ($profile && $isPublic) {
            if ($neo->available()) {
                try {
                    $match = $graph->q1($profile->id, 1, $posting->id)['rows'][0] ?? null;
                } catch (\Throwable $e) {
                    $matchError = 'Skor kecocokan belum dapat dihitung.';
                }
            } else {
                $matchError = 'Layanan rekomendasi tidak tersedia.';
            }
        }
        $mySkills = $profile ? $profile->skills->pluck('pivot.level', 'id')->all() : [];

        return view('public.job', [
            'vacancy'    => $posting, 'isPublic' => $isPublic, 'hasApplied' => $hasApplied,
            'isSaved'    => $user?->isSeeker() && $user->savedJobs()->where('job_posting_id', $posting->id)->exists(),
            'match'      => $match, 'matchError' => $matchError, 'mySkills' => $mySkills, 'profile' => $profile,
            'related'    => JobPosting::published()->with(['company', 'city', 'category'])->where('id', '!=', $posting->id)
                ->where('job_category_id', $posting->job_category_id)->latest('posted_at')->take(3)->get(),
        ]);
    }

    public function companies(Request $request): View
    {
        $q = $request->string('q')->limit(100)->toString();

        return view('public.companies', [
            'q'         => $q,
            'companies' => Company::where('verified', true)->with('industry', 'city')
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")
                    ->orWhereHas('industry', fn ($i) => $i->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('city', fn ($c) => $c->where('name', 'like', "%{$q}%"))))
                ->withCount(['jobPostings' => fn ($w) => $w->published()])
                ->orderBy('name')->paginate(12)->withQueryString(),
        ]);
    }

    public function company(Company $company): View
    {
        abort_unless($company->verified, 404);
        $company->load('industry', 'city');

        return view('public.company', [
            'company'   => $company,
            'vacancies' => $company->jobPostings()->published()->with(['category', 'city', 'company'])->latest('posted_at')->get(),
        ]);
    }
}
