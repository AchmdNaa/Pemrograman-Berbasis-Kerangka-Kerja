<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationStatusRequest;
use App\Models\Application;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** US8: perusahaan mengelola pelamar dan mengubah status lamaran. */
class ApplicationController extends Controller
{
    public function __construct(private ApplicationService $service)
    {
    }

    public function index(Request $request): View
    {
        $company = $request->user()->company;
        $vacancy = $request->integer('vacancy') ?: null;
        $status = array_key_exists((string) $request->query('status'), Application::STATUSES) ? $request->query('status') : null;
        $q = $request->string('q')->limit(100)->toString();

        return view('company.applications.index', [
            'filters' => compact('vacancy', 'status', 'q'),
            'vacancies' => $company->jobPostings()->orderBy('title')->get(['id', 'title']),
            'applications' => Application::query()
                ->whereHas('jobPosting', fn ($p) => $p->where('company_id', $company->id))
                ->with(['seeker.user', 'jobPosting'])
                ->when($vacancy, fn ($w) => $w->where('job_posting_id', $vacancy))
                ->when($status, fn ($w) => $w->where('status', $status))
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('code', 'like', "%{$q}%")
                    ->orWhereHas('seeker.user', fn ($u) => $u->where('name', 'like', "%{$q}%"))))
                ->latest('applied_at')->paginate(12)->withQueryString(),
        ]);
    }

    public function show(Application $application): View
    {
        Gate::authorize('updateStatus', $application);
        $application->load(['jobPosting.skills', 'seeker.user', 'seeker.skills', 'seeker.city', 'seeker.education', 'histories.changer']);

        return view('company.applications.show', compact('application'));
    }

    public function updateStatus(ApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        Gate::authorize('updateStatus', $application);
        $data = $request->validated();
        $this->service->changeStatus($application, $data['status'], $request->user(), $data['note'] ?? null, $data);

        return back()->with('success', 'Status lamaran diubah menjadi ' . $application->statusLabel() . ' dan pelamar telah diberi notifikasi.');
    }
}
