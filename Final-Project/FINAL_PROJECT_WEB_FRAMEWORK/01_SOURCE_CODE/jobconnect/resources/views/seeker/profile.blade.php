@extends('layouts.panel')
@section('title', 'Profil & Skill')
@section('subtitle', 'Profil dan skill yang lengkap membuat rekomendasi lowongan lebih akurat')
@section('content')
<div class="row g-4">
    <div class="col-xl-7">
        <form method="POST" action="{{ route('seeker.profile.update') }}" enctype="multipart/form-data" class="card mb-4" novalidate>
            @csrf @method('PUT')
            <div class="card-header"><i class="bi bi-person-badge"></i> Data diri &amp; pendidikan</div>
            <div class="card-body row g-3">
                <div class="col-12"><label class="form-label required" for="headline">Judul profil</label><input class="form-control @error('headline') is-invalid @enderror" id="headline" name="headline" value="{{ old('headline', $profile->headline) }}" placeholder="mis. Fresh graduate · calon Data Analyst" maxlength="150">@include('partials.error', ['name' => 'headline'])</div>
                <div class="col-md-6"><label class="form-label required" for="seeker_type">Status</label>
                    <select class="form-select @error('seeker_type') is-invalid @enderror" id="seeker_type" name="seeker_type">@foreach (\App\Models\SeekerProfile::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('seeker_type', $profile->seeker_type) === $k)>{{ $v }}</option>@endforeach</select>@include('partials.error', ['name' => 'seeker_type'])</div>
                <div class="col-md-6"><label class="form-label required" for="city_id">Kota domisili</label>
                    <select class="form-select @error('city_id') is-invalid @enderror" id="city_id" name="city_id"><option value="">- Pilih -</option>@foreach ($cities as $id => $n)<option value="{{ $id }}" @selected((int) old('city_id', $profile->city_id) === $id)>{{ $n }}</option>@endforeach</select>@include('partials.error', ['name' => 'city_id'])</div>
                <div class="col-md-6"><label class="form-label required" for="education_id">Pendidikan terakhir</label>
                    <select class="form-select @error('education_id') is-invalid @enderror" id="education_id" name="education_id"><option value="">- Pilih -</option>@foreach ($educations as $id => $n)<option value="{{ $id }}" @selected((int) old('education_id', $profile->education_id) === $id)>{{ $n }}</option>@endforeach</select>@include('partials.error', ['name' => 'education_id'])</div>
                <div class="col-md-3"><label class="form-label" for="graduation_year">Tahun lulus</label><input type="number" class="form-control @error('graduation_year') is-invalid @enderror" id="graduation_year" name="graduation_year" value="{{ old('graduation_year', $profile->graduation_year) }}">@include('partials.error', ['name' => 'graduation_year'])</div>
                <div class="col-md-3"><label class="form-label" for="gpa">IPK</label><input class="form-control @error('gpa') is-invalid @enderror" id="gpa" name="gpa" value="{{ old('gpa', $profile->gpa) }}" placeholder="3,50" inputmode="decimal">@include('partials.error', ['name' => 'gpa'])</div>
                <div class="col-md-4"><label class="form-label" for="birth_date">Tanggal lahir</label><input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date', $profile->birth_date?->format('Y-m-d')) }}">@include('partials.error', ['name' => 'birth_date'])</div>
                <div class="col-md-4"><label class="form-label" for="gender">Jenis kelamin</label>
                    <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender"><option value="">- Pilih -</option><option value="L" @selected(old('gender', $profile->gender) === 'L')>Laki-laki</option><option value="P" @selected(old('gender', $profile->gender) === 'P')>Perempuan</option></select>@include('partials.error', ['name' => 'gender'])</div>
                <div class="col-md-4"><label class="form-label required" for="years_experience">Pengalaman (tahun)</label><input type="number" min="0" max="50" class="form-control @error('years_experience') is-invalid @enderror" id="years_experience" name="years_experience" value="{{ old('years_experience', $profile->years_experience ?? 0) }}">@include('partials.error', ['name' => 'years_experience'])</div>
                <div class="col-md-6"><label class="form-label" for="expected_salary">Gaji yang diharapkan (Rp)</label><input class="form-control @error('expected_salary') is-invalid @enderror" id="expected_salary" name="expected_salary" value="{{ old('expected_salary', $profile->expected_salary) }}" inputmode="numeric" data-rupiah>@include('partials.error', ['name' => 'expected_salary'])</div>
                <div class="col-md-6"><label class="form-label" for="cv">{{ $profile->cv_path ? 'Ganti CV' : 'Unggah CV' }} (PDF ≤ 2 MB)</label><input type="file" class="form-control @error('cv') is-invalid @enderror" id="cv" name="cv" accept="application/pdf" data-preview="#cv-preview">@include('partials.error', ['name' => 'cv'])
                    <div class="form-text" id="cv-preview">@if ($profile->cv_path)<a href="{{ route('seeker.profile.cv') }}" target="_blank"><i class="bi bi-file-earmark-pdf"></i> {{ $profile->cv_original_name }}</a>@else Belum ada CV. @endif</div></div>
                <div class="col-12"><label class="form-label" for="summary">Ringkasan diri</label><textarea class="form-control @error('summary') is-invalid @enderror" id="summary" name="summary" rows="4" data-count="2000">{{ old('summary', $profile->summary) }}</textarea>@include('partials.error', ['name' => 'summary'])</div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <span class="small text-muted"><i class="bi bi-shield-lock"></i> CV disimpan privat</span>
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Profil</button>
            </div>
        </form>
    </div>

    <div class="col-xl-5">
        <form method="POST" action="{{ route('seeker.profile.skills') }}" class="card" id="skill" novalidate>
            @csrf @method('PUT')
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-lightning"></i> Skill &amp; level</span>
                <span class="small fw-normal text-muted">1 dasar · 3 menengah · 5 ahli</span>
            </div>
            <div class="card-body">
                @error('skills')<div class="alert alert-danger small py-2">{{ $message }}</div>@enderror
                @php($rows = old('skills', $profile->skills->map(fn ($s) => ['skill_id' => $s->id, 'level' => $s->pivot->level])->all()))
                <div id="skill-rows">
                    @foreach ($rows as $i => $row)
                        @include('seeker.partials.skill-row', ['i' => $i, 'row' => $row])
                    @endforeach
                </div>
                <template id="skill-template">@include('seeker.partials.skill-row', ['i' => '__I__', 'row' => ['skill_id' => null, 'level' => 3]])</template>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-skill"><i class="bi bi-plus-lg"></i> Tambah skill</button>
                <div class="small text-muted mt-3"><i class="bi bi-diagram-3"></i> Skill disimpan di MySQL lalu otomatis disalin ke graph Neo4j untuk rekomendasi.</div>
            </div>
            <div class="card-footer bg-white text-end"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Skill</button></div>
        </form>
        <div class="card mt-4">
            <div class="card-body">
                @php($pct = $profile->completeness())
                <div class="d-flex justify-content-between small mb-1"><span>Kelengkapan profil</span><strong>{{ $pct }}%</strong></div>
                <div class="progress" style="height: 8px"><div class="progress-bar" style="width: {{ $pct }}%; background: var(--jc)"></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    (() => {
        const wrap = document.getElementById('skill-rows');
        const tpl = document.getElementById('skill-template').innerHTML;
        let n = wrap.children.length + 100;
        document.getElementById('add-skill').addEventListener('click', () => {
            wrap.insertAdjacentHTML('beforeend', tpl.replaceAll('__I__', n++));
        });
        wrap.addEventListener('click', e => { if (e.target.closest('.remove-row')) e.target.closest('.skill-row').remove(); });
    })();
</script>
@endpush
