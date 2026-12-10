<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedJobController extends Controller
{
    public function index(Request $request): View
    {
        return view('seeker.saved', [
            'vacancies'  => $request->user()->savedJobs()->with(['company', 'category', 'city'])->orderByPivot('created_at', 'desc')->paginate(10),
            'appliedIds' => $request->user()->seekerProfile->applications()->pluck('job_posting_id')->all(),
        ]);
    }

    public function toggle(Request $request, JobPosting $posting): RedirectResponse
    {
        $already = $request->user()->savedJobs()->where('job_posting_id', $posting->id)->exists();
        if (! $already && ! $posting->loadMissing('company')->isAcceptingApplications()) {
            return back()->with('error', 'Lowongan ini tidak dapat disimpan karena sudah ditutup.');
        }
        $result = $request->user()->savedJobs()->toggle($posting->id);

        return back()->with('success', ! empty($result['attached']) ? 'Lowongan disimpan.' : 'Lowongan dihapus dari daftar simpan.');
    }
}
