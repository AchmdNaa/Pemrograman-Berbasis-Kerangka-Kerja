@extends('layouts.panel')
@section('title', $vacancy->exists ? 'Edit Lowongan' : 'Buat Lowongan')
@section('content')
@unless ($company->verified)
    <div class="alert alert-warning small"><i class="bi bi-info-circle"></i> Perusahaan belum diverifikasi: lowongan hanya bisa disimpan sebagai <strong>draf</strong> sampai admin memverifikasi perusahaan Anda.</div>
@endunless
<form method="POST" action="{{ $vacancy->exists ? route('company.postings.update', $vacancy) : route('company.postings.store') }}" novalidate data-once>
    @csrf
    @if ($vacancy->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-briefcase"></i> Detail lowongan</div>
                <div class="card-body row g-3">
                    <div class="col-md-7"><label class="form-label required" for="title">Judul lowongan</label><input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $vacancy->title) }}" maxlength="150" placeholder="mis. Backend Developer (Laravel)">@include('partials.error', ['name' => 'title'])</div>
                    <div class="col-md-5"><label class="form-label required" for="job_category_id">Kategori pekerjaan</label>
                        <select class="form-select @error('job_category_id') is-invalid @enderror" id="job_category_id" name="job_category_id"><option value="">- Pilih -</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected((int) old('job_category_id', $vacancy->job_category_id) === $c->id)>{{ $c->name }} ({{ $c->levelLabel() }})</option>@endforeach</select>@include('partials.error', ['name' => 'job_category_id'])</div>
                    <div class="col-md-4"><label class="form-label required" for="work_type">Tipe kerja</label>
                        <select class="form-select @error('work_type') is-invalid @enderror" id="work_type" name="work_type">@foreach (\App\Models\JobPosting::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('work_type', $vacancy->work_type) === $k)>{{ $v }}</option>@endforeach</select>@include('partials.error', ['name' => 'work_type'])</div>
                    <div class="col-md-4"><label class="form-label required" for="work_mode">Sistem kerja</label>
                        <select class="form-select @error('work_mode') is-invalid @enderror" id="work_mode" name="work_mode">@foreach (\App\Models\JobPosting::MODES as $k => $v)<option value="{{ $k }}" @selected(old('work_mode', $vacancy->work_mode) === $k)>{{ $v }}</option>@endforeach</select>@include('partials.error', ['name' => 'work_mode'])</div>
                    <div class="col-md-4"><label class="form-label required" for="city_id">Kota</label>
                        <select class="form-select @error('city_id') is-invalid @enderror" id="city_id" name="city_id"><option value="">- Pilih -</option>@foreach ($cities as $id => $n)<option value="{{ $id }}" @selected((int) old('city_id', $vacancy->city_id) === $id)>{{ $n }}</option>@endforeach</select>@include('partials.error', ['name' => 'city_id'])</div>
                    <div class="col-12"><label class="form-label required" for="description">Deskripsi &amp; tanggung jawab</label><textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="7" data-count="5000">{{ old('description', $vacancy->description) }}</textarea>@include('partials.error', ['name' => 'description'])</div>
                    <div class="col-12"><label class="form-label" for="requirements">Persyaratan lain</label><textarea class="form-control @error('requirements') is-invalid @enderror" id="requirements" name="requirements" rows="4" data-count="5000" placeholder="- Pendidikan minimal S1&#10;- Bersedia ditempatkan di ...">{{ old('requirements', $vacancy->requirements) }}</textarea>@include('partials.error', ['name' => 'requirements'])</div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="bi bi-lightning"></i> Skill yang dibutuhkan <span class="text-danger">*</span></span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="fill-from-category"><i class="bi bi-magic"></i> Isi dari kategori pekerjaan</button>
                </div>
                <div class="card-body">
                    @error('skills')<div class="alert alert-danger small py-2">{{ $message }}</div>@enderror
                    <div class="row small text-muted fw-semibold mb-1 d-none d-md-flex"><div class="col">Skill</div><div class="col-auto" style="width:110px">Wajib?</div><div class="col-auto" style="width:150px">Level minimum</div><div class="col-auto" style="width:40px"></div></div>
                    <div id="skill-rows">@foreach ($skillRows as $i => $row)@include('company.postings.skill-row', ['i' => $i, 'row' => $row])@endforeach</div>
                    <template id="skill-template">@include('company.postings.skill-row', ['i' => '__I__', 'row' => ['skill_id' => null, 'is_required' => true, 'min_level' => 2]])</template>
                    <button type="button" class="btn btn-sm btn-light mt-2" id="add-skill"><i class="bi bi-plus-lg"></i> Tambah skill</button>
                    <div class="form-text">Minimal 1 skill wajib. Skill wajib berbobot 2× saat menghitung skor kecocokan pelamar.</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-sliders"></i> Kualifikasi &amp; kompensasi</div>
                <div class="card-body row g-3">
                    <div class="col-6"><label class="form-label" for="salary_min">Gaji min (Rp)</label><input class="form-control @error('salary_min') is-invalid @enderror" id="salary_min" name="salary_min" value="{{ old('salary_min', $vacancy->salary_min) }}" inputmode="numeric" data-rupiah>@include('partials.error', ['name' => 'salary_min'])</div>
                    <div class="col-6"><label class="form-label" for="salary_max">Gaji maks (Rp)</label><input class="form-control @error('salary_max') is-invalid @enderror" id="salary_max" name="salary_max" value="{{ old('salary_max', $vacancy->salary_max) }}" inputmode="numeric" data-rupiah>@include('partials.error', ['name' => 'salary_max'])</div>
                    <div class="col-6"><label class="form-label required" for="min_experience">Pengalaman min (th)</label><input type="number" min="0" max="30" class="form-control @error('min_experience') is-invalid @enderror" id="min_experience" name="min_experience" value="{{ old('min_experience', $vacancy->min_experience) }}">@include('partials.error', ['name' => 'min_experience'])</div>
                    <div class="col-6"><label class="form-label required" for="quota">Kuota</label><input type="number" min="1" max="1000" class="form-control @error('quota') is-invalid @enderror" id="quota" name="quota" value="{{ old('quota', $vacancy->quota) }}">@include('partials.error', ['name' => 'quota'])</div>
                    <div class="col-12"><label class="form-label required" for="deadline">Batas lamaran</label><input type="date" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline', $vacancy->deadline?->format('Y-m-d')) }}">@include('partials.error', ['name' => 'deadline'])</div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <label class="form-label required">Status publikasi</label>
                    @foreach (\App\Models\JobPosting::STATUSES as $k => $v)
                        <div class="form-check"><input class="form-check-input" type="radio" name="status" id="status-{{ $k }}" value="{{ $k }}" @checked(old('status', $vacancy->status) === $k)><label class="form-check-label" for="status-{{ $k }}">{{ $v }} <span class="small text-muted">{{ ['draft' => '— belum tampil', 'open' => '— tampil & menerima lamaran', 'closed' => '— tidak menerima lamaran'][$k] }}</span></label></div>
                    @endforeach
                    @include('partials.error', ['name' => 'status'])
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ $vacancy->exists ? route('company.postings.show', $vacancy) : route('company.postings.index') }}" class="btn btn-light flex-fill">Batal</a>
                        <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-save"></i> Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
    (() => {
        // Skill per kategori pekerjaan (essential → wajib, optional → opsional)
        const catSkills = @json($categories->mapWithKeys(fn ($c) => [$c->id => $c->skills->map(fn ($s) => ['id' => $s->id, 'req' => $s->pivot->type === 'essential'])->values()]));
        const levelByCareer = @json($categories->mapWithKeys(fn ($c) => [$c->id => \App\Services\Graph\GraphSyncService::TARGET_LEVEL[$c->career_level]]));
        const wrap = document.getElementById('skill-rows');
        const tpl = document.getElementById('skill-template').innerHTML;
        let n = 1000;
        const add = (skill, req, lvl) => {
            wrap.insertAdjacentHTML('beforeend', tpl.replaceAll('__I__', n++));
            const row = wrap.lastElementChild;
            if (skill) row.querySelector('select[name$="[skill_id]"]').value = skill;
            row.querySelector('input[type=checkbox]').checked = req;
            row.querySelector('select[name$="[min_level]"]').value = lvl;
        };
        document.getElementById('add-skill').addEventListener('click', () => add(null, true, 2));
        wrap.addEventListener('click', e => { if (e.target.closest('.remove-row')) e.target.closest('.skill-row').remove(); });
        document.getElementById('fill-from-category').addEventListener('click', () => {
            const cat = document.getElementById('job_category_id').value;
            if (!cat) { alert('Pilih kategori pekerjaan terlebih dahulu.'); return; }
            const existing = [...wrap.querySelectorAll('select[name$="[skill_id]"]')].map(s => s.value);
            (catSkills[cat] || []).filter(s => !existing.includes(String(s.id))).forEach(s => add(s.id, s.req, s.req ? levelByCareer[cat] : 2));
        });
    })();
</script>
@endpush
