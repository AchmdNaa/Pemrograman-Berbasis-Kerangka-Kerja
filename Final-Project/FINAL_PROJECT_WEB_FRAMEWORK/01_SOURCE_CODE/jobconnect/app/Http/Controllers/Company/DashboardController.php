<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->company->load('industry', 'city');
        $postingIds = $company->jobPostings()->pluck('id');
        $byStatus = Application::whereIn('job_posting_id', $postingIds)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('company.dashboard', [
            'company' => $company,
            'stats' => [
                'open'       => $company->jobPostings()->where('status', 'open')->whereDate('deadline', '>=', today())->count(),
                'applicants' => (int) $byStatus->sum(),
                'new'        => (int) ($byStatus['dikirim'] ?? 0),
                'interview'  => (int) ($byStatus['wawancara'] ?? 0),
                'accepted'   => (int) ($byStatus['diterima'] ?? 0),
                'views'      => (int) $company->jobPostings()->sum('views'),
            ],
            'funnel' => collect(Application::STATUSES)->map(fn ($label, $k) => ['label' => $label, 'total' => (int) ($byStatus[$k] ?? 0)]),
            'latestApplications' => Application::whereIn('job_posting_id', $postingIds)->with(['seeker.user', 'jobPosting'])->latest('applied_at')->take(6)->get(),
            'topVacancies' => $company->jobPostings()->withCount('applications')->orderByDesc('applications_count')->take(5)->get(),
            'upcoming' => Application::whereIn('job_posting_id', $postingIds)->where('status', 'wawancara')->where('interview_at', '>=', now())
                ->with(['seeker.user', 'jobPosting'])->orderBy('interview_at')->take(5)->get(),
        ]);
    }
}
