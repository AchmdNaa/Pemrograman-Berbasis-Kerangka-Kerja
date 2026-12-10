@extends('layouts.public')
@section('title', $company->name)
@section('content')
<div class="card mb-4 overflow-hidden">
    <div style="height: 110px; background: linear-gradient(120deg, #0f172a, #0d9488)"></div>
    <div class="card-body p-4" style="margin-top: -60px">
        <div class="d-flex flex-wrap gap-3 align-items-end">
            <div class="bg-white p-1 rounded-4">@include('partials.company-logo', ['size' => 'lg'])</div>
            <div class="flex-grow-1">
                <h1 class="h3 fw-800 mb-0">{{ $company->name }} <i class="bi bi-patch-check-fill text-primary fs-5" title="Terverifikasi"></i></h1>
                <div class="text-muted small">{{ $company->industry?->name }} · {{ $company->city?->name }} · {{ $company->sizeLabel() }} @if($company->employee_range)· {{ $company->employee_range }} karyawan @endif @if($company->founded_year)· berdiri {{ $company->founded_year }}@endif</div>
            </div>
            @if ($company->website)<a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer nofollow" class="btn btn-outline-primary btn-sm"><i class="bi bi-globe"></i> Website</a>@endif
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card"><div class="card-header">Tentang perusahaan</div>
            <div class="card-body small">
                <p class="job-body text-secondary">{{ $company->description ?: 'Belum ada deskripsi.' }}</p>
                @if ($company->address)<div><i class="bi bi-geo-alt"></i> {{ $company->address }}</div>@endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <h2 class="h5 fw-800 mb-3">Lowongan aktif ({{ $vacancies->count() }})</h2>
        <div class="row g-3">
            @forelse ($vacancies as $vacancy)
                <div class="col-md-6">@include('partials.job-card')</div>
            @empty
                <div class="col-12"><div class="card">@include('partials.empty', ['title' => 'Belum ada lowongan aktif'])</div></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
