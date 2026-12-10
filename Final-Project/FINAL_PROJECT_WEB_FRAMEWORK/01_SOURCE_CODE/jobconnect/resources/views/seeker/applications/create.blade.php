@extends('layouts.panel')
@section('title', 'Kirim Lamaran')
@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <form method="POST" action="{{ route('seeker.applications.store', $vacancy) }}" enctype="multipart/form-data" class="card needs-validation" novalidate data-once>
            @csrf
            <div class="card-header"><i class="bi bi-send"></i> Formulir lamaran</div>
            <div class="card-body">
                <div class="mb-4">
                    <label class="form-label required" for="cover_letter">Surat lamaran / pesan untuk perekrut</label>
                    <textarea class="form-control @error('cover_letter') is-invalid @enderror" id="cover_letter" name="cover_letter" rows="9" minlength="50" maxlength="3000" required data-count="3000" placeholder="Ceritakan mengapa kamu cocok untuk posisi ini...">{{ old('cover_letter', "Dengan hormat,\n\nSaya ingin melamar posisi {$vacancy->title} di {$vacancy->company->name}. ") }}</textarea>
                    @error('cover_letter')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Minimal 50 karakter.</div>@enderror
                </div>
                <label class="form-label required">CV yang dilampirkan</label>
                @php($src = old('cv_source', $profile->cv_path ? 'profile' : 'upload'))
                <div class="d-grid gap-2 mb-2">
                    <label class="border rounded-3 p-3 d-flex gap-2 {{ $profile->cv_path ? '' : 'opacity-50' }}">
                        <input class="form-check-input mt-1" type="radio" name="cv_source" value="profile" @checked($src === 'profile') @disabled(! $profile->cv_path)>
                        <span><span class="fw-semibold">Gunakan CV dari profil</span><br><span class="small text-muted">{{ $profile->cv_original_name ?? 'Belum ada CV di profil' }}</span></span>
                    </label>
                    <label class="border rounded-3 p-3 d-flex gap-2">
                        <input class="form-check-input mt-1" type="radio" name="cv_source" value="upload" @checked($src === 'upload')>
                        <span class="fw-semibold">Unggah CV baru khusus untuk lamaran ini</span>
                    </label>
                </div>
                <div class="d-none" data-show-when="cv_source=upload">
                    <input type="file" class="form-control @error('cv') is-invalid @enderror" name="cv" accept="application/pdf" data-req>
                    <div class="form-text">PDF, maksimal 2 MB.</div>
                </div>
                @include('partials.error', ['name' => 'cv'])
                @include('partials.error', ['name' => 'vacancy'])
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
                <a href="{{ route('jobs.show', $vacancy) }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim Lamaran</button>
            </div>
        </form>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-3 mb-3">@include('partials.company-logo', ['company' => $vacancy->company])<div><div class="fw-bold">{{ $vacancy->title }}</div><div class="small text-muted">{{ $vacancy->company->name }}</div></div></div>
                <div class="small d-grid gap-1">
                    <div><i class="bi bi-geo-alt"></i> {{ $vacancy->city->name }} · {{ $vacancy->modeLabel() }}</div>
                    <div><i class="bi bi-briefcase"></i> {{ $vacancy->typeLabel() }}</div>
                    <div><i class="bi bi-cash-stack"></i> {{ $vacancy->salaryRange() }}</div>
                    <div class="text-danger"><i class="bi bi-calendar-x"></i> Batas {{ tgl($vacancy->deadline, 'd F Y') }}</div>
                </div>
            </div>
        </div>
        <div class="card mt-3"><div class="card-body small text-muted"><i class="bi bi-info-circle"></i> Setelah dikirim, lamaran tidak bisa diubah. Kamu dapat membatalkan lamaran selama belum ada keputusan akhir.</div></div>
    </div>
</div>
@endsection
