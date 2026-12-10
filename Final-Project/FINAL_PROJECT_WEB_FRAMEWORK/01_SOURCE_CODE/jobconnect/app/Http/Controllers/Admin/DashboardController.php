<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Industry;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $start = Carbon::today()->subDays(13);
        $perDay = Application::where('applied_at', '>=', $start)->get(['applied_at'])->groupBy(fn ($a) => $a->applied_at->toDateString())->map->count();
        $statusCounts = Application::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.dashboard', [
            'stats' => [
                'seekers'      => User::where('role', 'seeker')->count(),
                'companies'    => Company::count(),
                'pending'      => Company::where('verified', false)->count(),
                'vacancies'    => JobPosting::published()->count(),
                'applications' => Application::count(),
                'accepted'     => Application::where('status', 'diterima')->count(),
            ],
            'chart' => collect(range(0, 13))->map(fn ($i) => ['label' => $start->copy()->addDays($i)->translatedFormat('d M'), 'total' => $perDay[$start->copy()->addDays($i)->toDateString()] ?? 0]),
            'statusChart' => collect(Application::STATUSES)->map(fn ($l, $k) => ['label' => $l, 'total' => (int) ($statusCounts[$k] ?? 0)])->values(),
            'industryChart' => Industry::orderBy('name')->get()->map(fn ($i) => ['label' => $i->name,
                'total' => JobPosting::published()->whereHas('company', fn ($c) => $c->where('industry_id', $i->id))->count()])->sortByDesc('total')->values(),
            'pendingCompanies' => Company::where('verified', false)->with('user', 'city')->latest()->take(5)->get(),
            'latestUsers' => User::latest('id')->take(5)->get(),
        ]);
    }
}
