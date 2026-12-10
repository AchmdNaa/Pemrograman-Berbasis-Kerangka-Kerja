@extends('layouts.public')
@section('title', 'Daftar Perusahaan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div><h1 class="h4 fw-800 mb-0">Perusahaan Terverifikasi</h1><div class="small text-muted">{{ $companies->total() }} perusahaan terdaftar dan terverifikasi admin</div></div>
    <form class="d-flex gap-2" method="GET"><input class="form-control" name="q" value="{{ $q }}" placeholder="Nama, industri, kota" aria-label="Cari perusahaan"><button class="btn btn-primary"><i class="bi bi-search"></i></button></form>
</div>
<div class="row g-3">
    @forelse ($companies as $company)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('companies.show', $company) }}" class="card h-100 job-card">
                <div class="card-body">
                    <div class="d-flex gap-3 align-items-center mb-2">
                        @include('partials.company-logo')
                        <div class="min-w-0"><div class="fw-bold text-dark text-truncate">{{ $company->name }}</div><div class="small text-muted">{{ $company->industry?->name }} · {{ $company->sizeLabel() }}</div></div>
                    </div>
                    <p class="small text-secondary mb-2">{{ \Illuminate\Support\Str::limit($company->description, 110) }}</p>
                    <div class="d-flex justify-content-between small"><span class="text-muted"><i class="bi bi-geo-alt"></i> {{ $company->city?->name }}</span><span class="text-primary fw-semibold">{{ $company->job_postings_count }} lowongan</span></div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="card">@include('partials.empty', ['icon' => 'buildings', 'title' => 'Perusahaan tidak ditemukan'])</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $companies->links() }}</div>
@endsection
