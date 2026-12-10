@extends('layouts.public')
@section('title', 'Portal Lowongan Kerja')

@section('hero')
<section class="hero py-5">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge rounded-pill bg-white bg-opacity-10 border border-light border-opacity-25 mb-3 px-3 py-2"><i class="bi bi-stars"></i> {{ $stats['vacancies'] }} lowongan aktif dari {{ $stats['companies'] }} perusahaan terverifikasi</span>
                <h1 class="display-5 mb-3">Hubungkan potensimu dengan <span style="color:#5eead4">karier yang tepat</span>.</h1>
                <p class="lead opacity-75 mb-4">Cari lowongan, lamar dengan CV di profilmu, lalu pantau status lamaran dari satu dashboard.</p>
                <form action="{{ route('jobs.index') }}" method="GET" class="search-box">
                    <div class="row g-1 align-items-center">
                        <div class="col-md-5"><div class="input-group"><span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span><input class="form-control form-control-lg" name="q" placeholder="Posisi atau perusahaan" aria-label="Kata kunci"></div></div>
                        <div class="col-md-4 border-start"><div class="input-group"><span class="input-group-text bg-white border-0"><i class="bi bi-geo-alt"></i></span><select class="form-select form-select-lg" name="city" aria-label="Kota"><option value="">Semua kota</option>@foreach ($cities as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach</select></div></div>
                        <div class="col-md-3 d-grid"><button class="btn btn-primary btn-lg">Cari</button></div>
                    </div>
                </form>
                <div class="small opacity-75 mt-3">Populer:
                    @foreach (['Data Analyst', 'Laravel', 'Python', 'SOC Analyst', 'Magang'] as $kw)
                        <a href="{{ route('jobs.index', ['q' => $kw]) }}" class="badge rounded-pill bg-white bg-opacity-10 text-white fw-normal ms-1">{{ $kw }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 text-center">
                    @foreach ([['vacancies', 'Lowongan aktif', 'briefcase'], ['companies', 'Perusahaan', 'buildings'], ['applications', 'Lamaran dikirim', 'send'], ['accepted', 'Pelamar diterima', 'trophy']] as [$k, $lbl, $ic])
                        <div class="col-6">
                            <div class="rounded-4 p-3 hero-stat" style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12)">
                                <i class="bi bi-{{ $ic }} fs-3" style="color:#5eead4"></i>
                                <div class="num">{{ number_format($stats[$k], 0, ',', '.') }}</div>
                                <div class="small opacity-75">{{ $lbl }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section class="my-4">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div><h2 class="h4 fw-800 mb-0">Posisi paling banyak dibuka</h2><div class="text-muted small">Temukan lowongan sesuai posisi incaranmu</div></div>
    </div>
    <div class="row g-3">
        @foreach ($categories as $cat)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('jobs.index', ['category' => $cat->slug]) }}" class="card category-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="icon"><i class="bi bi-{{ $cat->icon }}"></i></span>
                        <div><div class="fw-semibold text-dark small">{{ $cat->name }}</div><div class="small text-muted">{{ $cat->job_postings_count }} lowongan · {{ $cat->levelLabel() }}</div></div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="my-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div><h2 class="h4 fw-800 mb-0">Lowongan terbaru</h2><div class="text-muted small">Baru saja dipasang oleh perusahaan</div></div>
        <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary btn-sm">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @forelse ($latest as $vacancy)
            <div class="col-md-6 col-lg-4">@include('partials.job-card')</div>
        @empty
            <div class="col-12">@include('partials.empty', ['title' => 'Belum ada lowongan aktif'])</div>
        @endforelse
    </div>
</section>

<section class="my-5">
    <h2 class="h4 fw-800 mb-3">Perusahaan yang sedang merekrut</h2>
    <div class="row g-3">
        @foreach ($companies as $company)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('companies.show', $company) }}" class="card h-100 job-card">
                    <div class="card-body d-flex gap-3 align-items-center">
                        @include('partials.company-logo')
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark text-truncate">{{ $company->name }}</div>
                            <div class="small text-muted">{{ $company->industry?->name }} · {{ $company->city?->name }}</div>
                            <div class="small text-primary fw-semibold">{{ $company->job_postings_count }} lowongan aktif</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section class="my-5">
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100 bg-primary-soft">
                <div class="card-body p-4">
                    <h3 class="h5 fw-800"><i class="bi bi-person-workspace"></i> Untuk pencari kerja</h3>
                    <ol class="small mb-3 ps-3"><li>Buat akun, isi profil &amp; skill beserta levelnya</li><li>Lihat lowongan paling cocok, skill gap, dan jalur karier</li><li>Lamar lowongan dan pantau statusnya</li></ol>
                    <a href="{{ route('register') }}" class="btn btn-primary">Mulai cari kerja</a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100 text-white" style="background: var(--ink)">
                <div class="card-body p-4">
                    <h3 class="h5 fw-800"><i class="bi bi-buildings"></i> Untuk perusahaan</h3>
                    <ol class="small mb-3 ps-3 opacity-75"><li>Daftarkan perusahaan &amp; tunggu verifikasi</li><li>Pasang lowongan</li><li>Seleksi pelamar dari dashboard</li></ol>
                    <a href="{{ route('register', ['role' => 'company']) }}" class="btn btn-light">Pasang lowongan</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
