<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->limit(100)->toString(),
            'status' => array_key_exists((string) $request->query('status'), Application::STATUSES) ? $request->query('status') : null,
            'company' => $request->integer('company') ?: null,
        ];

        return view('admin.applications.index', [
            'filters' => $filters,
            'companies' => Company::orderBy('name')->pluck('name', 'id'),
            'applications' => Application::with(['seeker.user', 'jobPosting.company'])
                ->when($filters['q'], fn ($w, $q) => $w->where(fn ($x) => $x->where('code', 'like', "%{$q}%")
                    ->orWhereHas('seeker.user', fn ($u) => $u->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('jobPosting', fn ($v) => $v->where('title', 'like', "%{$q}%"))))
                ->when($filters['status'], fn ($w, $v) => $w->where('status', $v))
                ->when($filters['company'], fn ($w, $v) => $w->whereHas('jobPosting', fn ($x) => $x->where('company_id', $v)))
                ->latest('applied_at')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Application $application): View
    {
        $application->load(['jobPosting.company', 'jobPosting.skills', 'seeker.user', 'seeker.skills', 'seeker.city', 'seeker.education', 'histories.changer']);

        return view('admin.applications.show', compact('application'));
    }
}
