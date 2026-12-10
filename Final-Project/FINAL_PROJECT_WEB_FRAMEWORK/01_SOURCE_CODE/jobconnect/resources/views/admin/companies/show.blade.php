@extends('layouts.panel')
@section('title', $company->name)
@section('content')
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card">
            <div class="card-body text-center p-4">
                @include('partials.company-logo', ['size' => 'lg'])
                <h2 class="h5 fw-bold mt-3 mb-0">{{ $company->name }}</h2>
                <div class="text-muted small mb-3">{{ $company->industry?->name }} · {{ $company->city?->name }} · {{ $company->sizeLabel() }}</div>
                @if ($company->verified)<span class="badge text-bg-success mb-3"><i class="bi bi-patch-check"></i> Terverifikasi {{ tgl($company->verified_at) }}</span>@else<span class="badge text-bg-warning mb-3">Menunggu verifikasi</span>@endif
                <form method="POST" action="{{ route('admin.companies.verify', $company) }}" @if($company->verified) data-confirm="Cabut verifikasi perusahaan ini?" @endif>@csrf @method('PATCH')
                    <button class="btn w-100 {{ $company->verified ? 'btn-outline-danger' : 'btn-success' }}"><i class="bi bi-{{ $company->verified ? 'x-circle' : 'patch-check' }}"></i> {{ $company->verified ? 'Cabut Verifikasi' : 'Verifikasi Perusahaan' }}</button>
                </form>
            </div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item"><i class="bi bi-person"></i> {{ $company->user->name }} ({{ $company->user->email }})</li>
                <li class="list-group-item"><i class="bi bi-telephone"></i> {{ $company->user->phone ?? '-' }}</li>
                <li class="list-group-item"><i class="bi bi-geo-alt"></i> {{ $company->address ?? '-' }}</li>
                <li class="list-group-item"><i class="bi bi-globe"></i> {{ $company->website ?? '-' }}</li>
                <li class="list-group-item"><i class="bi bi-people"></i> {{ $company->employee_range ?? '-' }} karyawan · berdiri {{ $company->founded_year ?? '-' }}</li>
                <li class="list-group-item"><i class="bi bi-calendar"></i> Mendaftar {{ tgl($company->created_at, 'd F Y') }}</li>
            </ul>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card mb-4"><div class="card-header">Deskripsi</div><div class="card-body small job-body">{{ $company->description ?: 'Belum ada deskripsi.' }}</div></div>
        <div class="card">
            <div class="card-header">Lowongan ({{ $vacancies->count() }})</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Judul</th><th>Batas</th><th class="text-center">Lamaran</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($vacancies as $v)
                        <tr><td><a href="{{ route('jobs.show', $v) }}" target="_blank">{{ $v->title }}</a></td><td class="small">{{ tgl($v->deadline) }}</td><td class="text-center">{{ $v->applications_count }}</td><td>@include('partials.vacancy-status', ['vacancy' => $v])</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted small py-4">Belum ada lowongan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
