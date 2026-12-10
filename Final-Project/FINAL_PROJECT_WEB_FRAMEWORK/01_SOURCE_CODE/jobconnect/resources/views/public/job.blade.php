@extends('layouts.public')
@section('title', $vacancy->title)
@section('content')
@php($user = auth()->user())
<nav aria-label="breadcrumb"><ol class="breadcrumb small"><li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item"><a href="{{ route('jobs.index') }}">Lowongan</a></li><li class="breadcrumb-item active text-truncate">{{ $vacancy->title }}</li></ol></nav>

@unless ($isPublic)
    <div class="alert alert-warning"><i class="bi bi-info-circle"></i>
        @if ($vacancy->status === 'draft') Lowongan ini masih <strong>draf</strong> dan belum tampil ke publik (pratinjau).
        @elseif (! $vacancy->company->verified) Perusahaan belum diverifikasi, lowongan belum tampil ke publik.
        @else Lowongan ini <strong>sudah ditutup</strong> dan tidak menerima lamaran baru. @endif
    </div>
@endunless

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex gap-3 align-items-start">
                    @include('partials.company-logo', ['company' => $vacancy->company, 'size' => 'lg'])
                    <div class="flex-grow-1">
                        <h1 class="h3 fw-800 mb-1">{{ $vacancy->title }}</h1>
                        <a href="{{ route('companies.show', $vacancy->company) }}" class="fw-semibold">{{ $vacancy->company->name }}</a>
                        @if($vacancy->company->verified)<i class="bi bi-patch-check-fill text-primary" title="Terverifikasi"></i>@endif
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            <span class="chip"><i class="bi bi-geo-alt"></i> {{ $vacancy->city->name }}</span>
                            <span class="chip teal">{{ $vacancy->typeLabel() }}</span>
                            <span class="chip">{{ $vacancy->modeLabel() }}</span>
                            <span class="chip"><i class="bi bi-tag"></i> {{ $vacancy->category->name }}</span>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mt-2 small">
                    <div class="col-6 col-md-3"><div class="text-muted">Gaji</div><div class="fw-semibold">{{ $vacancy->salaryRange() }}</div></div>
                    <div class="col-6 col-md-3"><div class="text-muted">Pengalaman</div><div class="fw-semibold">{{ $vacancy->experienceLabel() }}</div></div>
                    <div class="col-6 col-md-3"><div class="text-muted">Kuota</div><div class="fw-semibold">{{ $vacancy->quota }} orang</div></div>
                    <div class="col-6 col-md-3"><div class="text-muted">Batas lamaran</div><div class="fw-semibold">{{ tgl($vacancy->deadline, 'd F Y') }}</div></div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-lightning"></i> Skill yang dibutuhkan</span>
                @if ($profile)<span class="small fw-normal text-muted"><span class="legend-dot" style="background:#86efac"></span>terpenuhi <span class="legend-dot ms-2" style="background:#fca5a5"></span>kurang</span>@endif
            </div>
            <div class="card-body">
                @foreach (['Wajib' => true, 'Opsional' => false] as $label => $req)
                    @php($list = $vacancy->skills->filter(fn ($s) => (bool) $s->pivot->is_required === $req))
                    @if ($list->isNotEmpty())
                        <div class="small fw-semibold text-muted mb-2">{{ $label }}</div>
                        <div class="d-flex flex-wrap gap-2 mb-3">@foreach ($list as $skill)@include('partials.skill-chip', ['mySkills' => $profile ? ($mySkills ?: [0 => 0]) : []])@endforeach</div>
                    @endif
                @endforeach
                <div class="small text-muted">Angka ≥ menunjukkan level minimum (1 = dasar … 5 = ahli).</div>
            </div>
        </div>
        <div class="card mb-4"><div class="card-header"><i class="bi bi-card-text"></i> Deskripsi Pekerjaan</div><div class="card-body job-body">{{ $vacancy->description }}</div></div>
        @if ($vacancy->requirements)<div class="card mb-4"><div class="card-header"><i class="bi bi-list-check"></i> Persyaratan</div><div class="card-body job-body">{{ $vacancy->requirements }}</div></div>@endif
    </div>

    <div class="col-lg-4">
        @if ($profile && $isPublic)
            <div class="card mb-4">
                <div class="card-body">
                    <div class="small fw-semibold text-muted mb-2"><i class="bi bi-stars text-primary"></i> Kecocokan dengan profilmu</div>
                    @if ($match)
                        <div class="d-flex align-items-center gap-3">
                            <div class="score-ring lg" style="--p: {{ $match['skor'] }}"><span>{{ $match['skor'] }}%</span></div>
                            <div class="small">
                                <div><i class="bi bi-check-circle text-success"></i> {{ count($match['skill_cocok']) }} skill terpenuhi</div>
                                <div><i class="bi bi-x-circle text-danger"></i> {{ count($match['skill_kurang']) }} skill perlu ditingkatkan</div>
                                <a href="{{ route('seeker.skill-gap', ['pekerjaan' => $vacancy->job_category_id]) }}" class="d-inline-block mt-1">Lihat skill gap &amp; kursus →</a>
                            </div>
                        </div>
                    @else
                        <div class="small text-muted"><i class="bi bi-cloud-slash"></i> {{ $matchError ?? 'Skor kecocokan belum tersedia.' }}</div>
                    @endif
                </div>
            </div>
        @endif
        <div class="card mb-4 position-sticky" style="top: 80px">
            <div class="card-body p-4">
                @if ($hasApplied)
                    <div class="text-center">
                        <i class="bi bi-check-circle-fill text-success display-6"></i>
                        <div class="fw-semibold mt-2">Anda sudah melamar</div>
                        <div class="my-2">@include('partials.status-badge', ['status' => $hasApplied->status])</div>
                        <a href="{{ route('seeker.applications.show', $hasApplied) }}" class="btn btn-outline-primary w-100">Lihat status lamaran</a>
                    </div>
                @elseif (! $isPublic)
                    <button class="btn btn-secondary w-100" disabled>Lowongan tidak menerima lamaran</button>
                @elseif (! $user)
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-2">Masuk untuk melamar</a>
                    <div class="small text-muted text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></div>
                @elseif ($user->isSeeker())
                    <a href="{{ route('seeker.applications.create', $vacancy) }}" class="btn btn-primary btn-lg w-100 mb-2"><i class="bi bi-send"></i> Lamar Sekarang</a>
                    <form method="POST" action="{{ route('seeker.saved.toggle', $vacancy) }}">@csrf
                        <button class="btn btn-outline-primary w-100"><i class="bi {{ $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i> {{ $isSaved ? 'Tersimpan' : 'Simpan lowongan' }}</button>
                    </form>
                @else
                    <div class="small text-muted text-center">Hanya akun pencari kerja yang dapat melamar.</div>
                @endif
                @can('manage', $vacancy)<a href="{{ route('company.postings.edit', $vacancy) }}" class="btn btn-outline-secondary w-100 mt-2"><i class="bi bi-pencil"></i> Edit lowongan</a>@endcan
                <hr>
                <div class="small d-grid gap-2 text-muted">
                    <div><i class="bi bi-calendar-plus"></i> Diposting {{ tgl($vacancy->posted_at ?? $vacancy->created_at, 'd F Y') }}</div>
                    <div><i class="bi bi-eye"></i> Dilihat {{ number_format($vacancy->views) }} kali</div>
                    @if ($isPublic)<div class="text-danger"><i class="bi bi-hourglass-split"></i> Ditutup {{ $vacancy->deadline->endOfDay()->diffForHumans() }}</div>@endif
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Tentang perusahaan</div>
            <div class="card-body small">
                <p class="text-secondary">{{ \Illuminate\Support\Str::limit($vacancy->company->description, 220) }}</p>
                <div><i class="bi bi-building"></i> {{ $vacancy->company->industry?->name }} · {{ $vacancy->company->sizeLabel() }}</div>
                <div><i class="bi bi-geo-alt"></i> {{ $vacancy->company->city?->name }}</div>
                @if ($vacancy->company->employee_range)<div><i class="bi bi-people"></i> {{ $vacancy->company->employee_range }} karyawan</div>@endif
            </div>
        </div>
    </div>
</div>

@if ($related->isNotEmpty())
    <h2 class="h5 fw-800 mt-4 mb-3">Lowongan serupa</h2>
    <div class="row g-3">@foreach ($related as $vacancy)<div class="col-md-4">@include('partials.job-card')</div>@endforeach</div>
@endif
@endsection
