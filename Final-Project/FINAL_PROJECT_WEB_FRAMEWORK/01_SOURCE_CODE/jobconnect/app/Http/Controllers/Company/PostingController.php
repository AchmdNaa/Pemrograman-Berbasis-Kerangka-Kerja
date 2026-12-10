<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobPostingRequest;
use App\Http\Requests\PostingStatusRequest;
use App\Models\Application;
use App\Models\City;
use App\Models\JobCategory;
use App\Models\JobPosting;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** A5: CRUD lowongan + skill wajib/opsional + level minimum. */
class PostingController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->company;
        $status = $request->query('status');
        $q = $request->string('q')->limit(100)->toString();

        return view('company.postings.index', [
            'company' => $company, 'status' => $status, 'q' => $q,
            'vacancies' => $company->jobPostings()->with(['category', 'city'])
                ->withCount(['applications', 'applications as new_count' => fn ($w) => $w->where('status', 'dikirim')])
                ->when(array_key_exists((string) $status, JobPosting::STATUSES), fn ($w) => $w->where('status', $status))
                ->when($q, fn ($w) => $w->where('title', 'like', "%{$q}%"))
                ->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        $company = $request->user()->company;

        return $this->form(new JobPosting([
            'status' => $company->verified ? 'open' : 'draft', 'quota' => 1, 'work_mode' => 'onsite', 'work_type' => 'full_time',
            'min_experience' => 0, 'deadline' => now()->addDays(30), 'city_id' => $company->city_id,
        ]), $company);
    }

    public function store(JobPostingRequest $request): RedirectResponse
    {
        $company = $request->user()->company;
        $data = $request->validated();
        $note = $this->enforceVerification($company, $data);

        $posting = DB::transaction(function () use ($company, $data) {
            $posting = $company->jobPostings()->create($this->fields($data) + ['slug' => $this->uniqueSlug($data['title'] . ' ' . $company->name)]);
            $posting->skills()->sync($this->skills($data));
            $posting->touch(); // sinkron ulang ke Neo4j dengan skill terbaru

            return $posting;
        });

        return redirect()->route('company.postings.show', $posting)->with('success', 'Lowongan berhasil dibuat.' . $note);
    }

    public function show(Request $request, JobPosting $posting): View
    {
        Gate::authorize('manage', $posting);
        $status = $request->query('status');

        return view('company.postings.show', [
            'vacancy' => $posting->load(['category', 'city', 'skills']), 'status' => $status,
            'applications' => $posting->applications()->with(['seeker.user', 'seeker.education', 'seeker.skills'])
                ->when(array_key_exists((string) $status, Application::STATUSES), fn ($w) => $w->where('status', $status))
                ->latest('applied_at')->paginate(10)->withQueryString(),
            'counts' => $posting->applications()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function edit(Request $request, JobPosting $posting): View
    {
        Gate::authorize('manage', $posting);

        return $this->form($posting->load('skills'), $request->user()->company);
    }

    public function update(JobPostingRequest $request, JobPosting $posting): RedirectResponse
    {
        Gate::authorize('manage', $posting);
        $data = $request->validated();
        $note = $this->enforceVerification($request->user()->company, $data);

        DB::transaction(function () use ($posting, $data) {
            $posting->update($this->fields($data, $posting));
            $posting->skills()->sync($this->skills($data));
            $posting->touch();
        });

        return redirect()->route('company.postings.show', $posting)->with('success', 'Lowongan berhasil diperbarui.' . $note);
    }

    public function destroy(JobPosting $posting): RedirectResponse
    {
        Gate::authorize('manage', $posting);
        if ($posting->applications()->exists()) {
            return back()->with('error', 'Lowongan yang sudah memiliki pelamar tidak dapat dihapus. Tutup lowongan sebagai gantinya.');
        }
        $posting->delete();

        return redirect()->route('company.postings.index')->with('success', 'Lowongan berhasil dihapus.');
    }

    public function toggleStatus(PostingStatusRequest $request, JobPosting $posting): RedirectResponse
    {
        Gate::authorize('manage', $posting);
        $data = $request->validated();

        if ($data['status'] === 'open') {
            if (! $request->user()->company->verified) {
                return back()->with('error', 'Perusahaan belum diverifikasi admin, lowongan belum bisa dibuka.');
            }
            if ($posting->deadline->endOfDay()->isPast()) {
                return back()->with('error', 'Batas lamaran sudah lewat. Ubah tanggal batas lamaran terlebih dahulu.');
            }
        }
        $posting->update(['status' => $data['status'], 'posted_at' => $posting->posted_at ?? ($data['status'] === 'open' ? today() : null)]);

        return back()->with('success', 'Status lowongan diubah menjadi ' . $posting->statusLabel() . '.');
    }

    private function form(JobPosting $posting, $company): View
    {
        $rows = old('skills', $posting->exists
            ? $posting->skills->map(fn ($s) => ['skill_id' => $s->id, 'is_required' => (bool) $s->pivot->is_required, 'min_level' => $s->pivot->min_level])->all()
            : []);

        return view('company.postings.form', [
            'vacancy' => $posting, 'company' => $company, 'skillRows' => $rows,
            'categories' => JobCategory::with('skills')->orderBy('name')->get(),
            'cities' => City::orderBy('name')->pluck('name', 'id'),
            'skillGroups' => Skill::orderBy('name')->get()->groupBy('category'),
        ]);
    }

    private function fields(array $data, ?JobPosting $existing = null): array
    {
        $fields = collect($data)->except('skills')->all();
        if ($fields['status'] === 'open') {
            $fields['posted_at'] = $existing?->posted_at ?? today(); // tanggal posting = pertama kali dibuka
        }

        return $fields;
    }

    private function skills(array $data): array
    {
        return collect($data['skills'])->mapWithKeys(fn ($s) => [$s['skill_id'] => ['is_required' => $s['is_required'], 'min_level' => $s['min_level']]])->all();
    }

    /** US9: perusahaan belum terverifikasi tidak bisa membuka lowongan. */
    private function enforceVerification($company, array &$data): string
    {
        if (! $company->verified && $data['status'] === 'open') {
            $data['status'] = 'draft';

            return ' Karena perusahaan belum diverifikasi admin, lowongan disimpan sebagai draf.';
        }

        return '';
    }

    private function uniqueSlug(string $text): string
    {
        $base = Str::limit(Str::slug($text), 170, '');
        do {
            $slug = $base . '-' . Str::lower(Str::random(5));
        } while (JobPosting::where('slug', $slug)->exists());

        return $slug;
    }
}
