<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostingStatusRequest;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobPosting;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Moderasi lowongan oleh admin. */
class PostingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->limit(100)->toString(),
            'status' => array_key_exists((string) $request->query('status'), JobPosting::STATUSES) ? $request->query('status') : null,
            'company' => $request->integer('company') ?: null,
            'category' => $request->integer('category') ?: null,
        ];

        return view('admin.postings.index', [
            'filters' => $filters,
            'companies' => Company::orderBy('name')->pluck('name', 'id'),
            'categories' => JobCategory::orderBy('name')->pluck('name', 'id'),
            'vacancies' => JobPosting::with(['company', 'category', 'city'])->withCount('applications')
                ->when($filters['q'], fn ($w, $q) => $w->where('title', 'like', "%{$q}%"))
                ->when($filters['status'], fn ($w, $v) => $w->where('status', $v))
                ->when($filters['company'], fn ($w, $v) => $w->where('company_id', $v))
                ->when($filters['category'], fn ($w, $v) => $w->where('job_category_id', $v))
                ->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function updateStatus(PostingStatusRequest $request, JobPosting $posting): RedirectResponse
    {
        $status = $request->validated()['status'];
        if ($status === 'open' && ! $posting->company->verified) {
            return back()->with('error', 'Perusahaan belum diverifikasi, lowongan tidak dapat dibuka.');
        }
        $posting->update(['status' => $status, 'posted_at' => $posting->posted_at ?? ($status === 'open' ? today() : null)]);
        UserNotification::send($posting->company->user_id, 'Status lowongan diubah admin', "Lowongan {$posting->title} kini berstatus {$posting->statusLabel()} oleh admin.",
            route('company.postings.show', $posting, false), 'warning');

        return back()->with('success', 'Status lowongan diperbarui.');
    }

    public function destroy(JobPosting $posting): RedirectResponse
    {
        if ($posting->applications()->exists()) {
            return back()->with('error', 'Lowongan yang memiliki lamaran tidak dapat dihapus. Tutup lowongan sebagai gantinya.');
        }
        $posting->delete();

        return back()->with('success', 'Lowongan berhasil dihapus.');
    }
}
