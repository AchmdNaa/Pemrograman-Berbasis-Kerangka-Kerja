<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyRequest;
use App\Models\Application;
use App\Models\JobPosting;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(private ApplicationService $service)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $applications = $request->user()->seekerProfile->applications()
            ->with('jobPosting.company')
            ->when(array_key_exists((string) $status, Application::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest('applied_at')->paginate(10)->withQueryString();

        return view('seeker.applications.index', compact('applications', 'status'));
    }

    public function create(Request $request, JobPosting $posting): View|RedirectResponse
    {
        if ($redirect = $this->guard($request, $posting)) {
            return $redirect;
        }

        return view('seeker.applications.create', ['vacancy' => $posting->load('company', 'city'), 'profile' => $request->user()->seekerProfile]);
    }

    public function store(ApplyRequest $request, JobPosting $posting): RedirectResponse
    {
        if ($redirect = $this->guard($request, $posting)) {
            return $redirect;
        }
        $profile = $request->user()->seekerProfile;
        $data = $request->validated();

        if ($data['cv_source'] === 'upload') {
            $cvPath = $request->file('cv')->store('cvs', 'local');
            $cvName = mb_substr(basename($request->file('cv')->getClientOriginalName()), 0, 200);
        } else {
            if (! $profile->cv_path) {
                return back()->withInput()->withErrors(['cv' => 'Anda belum memiliki CV di profil. Pilih "Unggah CV baru".']);
            }
            [$cvPath, $cvName] = [$profile->cv_path, $profile->cv_original_name];
        }

        $application = $this->service->submit($profile, $posting, [
            'cover_letter' => $data['cover_letter'], 'cv_path' => $cvPath, 'cv_original_name' => $cvName,
        ]);

        return redirect()->route('seeker.applications.show', $application)->with('success', "Lamaran berhasil dikirim dengan kode {$application->code}.");
    }

    public function show(Application $application): View
    {
        Gate::authorize('view', $application);
        $application->load(['jobPosting.company', 'jobPosting.city', 'histories.changer']);

        return view('seeker.applications.show', compact('application'));
    }

    public function withdraw(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('withdraw', $application);
        $this->service->withdraw($application, $request->user());

        return back()->with('success', 'Lamaran berhasil dibatalkan.');
    }

    /** Sebelum melamar: lowongan masih buka, profil lengkap, belum pernah melamar (US5). */
    private function guard(Request $request, JobPosting $posting): ?RedirectResponse
    {
        $posting->loadMissing('company');
        if (! $posting->isAcceptingApplications()) {
            return redirect()->route('jobs.show', $posting)->with('error', 'Lowongan ini sudah tidak menerima lamaran.');
        }
        $profile = $request->user()->seekerProfile;
        if ($existing = $profile?->applications()->where('job_posting_id', $posting->id)->first()) {
            return redirect()->route('seeker.applications.show', $existing)->with('error', 'Anda sudah melamar lowongan ini.');
        }
        if (! $profile || blank($profile->headline) || blank($profile->education_id) || blank($profile->city_id)) {
            return redirect()->route('seeker.profile.edit')->with('error', 'Lengkapi profil Anda (judul profil, pendidikan, kota) sebelum melamar.');
        }

        return null;
    }
}
