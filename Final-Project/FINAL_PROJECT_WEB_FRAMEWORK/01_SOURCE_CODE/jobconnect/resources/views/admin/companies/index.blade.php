@extends('layouts.panel')
@section('title', 'Perusahaan')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <ul class="nav nav-pills">
        @foreach (['' => 'Semua', 'pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi'] as $k => $v)
            <li class="nav-item"><a class="nav-link {{ (string) $status === $k ? 'active' : '' }}" href="{{ route('admin.companies.index', array_filter(['status' => $k])) }}">{{ $v }}</a></li>
        @endforeach
    </ul>
    <form method="GET" class="d-flex gap-2 filter">@if($status)<input type="hidden" name="status" value="{{ $status }}">@endif<input class="form-control" name="q" value="{{ $q }}" placeholder="Nama / kota" aria-label="Cari"><button class="btn btn-outline-primary"><i class="bi bi-search"></i></button></form>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Perusahaan</th><th>Industri</th><th>PIC</th><th class="text-center">Lowongan</th><th class="text-center">Lamaran</th><th>Verifikasi</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($companies as $c)
                <tr>
                    <td><div class="d-flex gap-2 align-items-center">@include('partials.company-logo', ['company' => $c, 'size' => 'sm'])<div><a href="{{ route('admin.companies.show', $c) }}" class="fw-semibold text-dark">{{ $c->name }}</a><div class="small text-muted">{{ $c->city?->name }} · {{ $c->sizeLabel() }}</div></div></div></td>
                    <td class="small">{{ $c->industry?->name }}</td>
                    <td class="small">{{ $c->user->name }}<div class="text-muted">{{ $c->user->email }}</div></td>
                    <td class="text-center">{{ $c->job_postings_count }}</td>
                    <td class="text-center">{{ $c->applications_count }}</td>
                    <td>@if ($c->verified)<span class="badge text-bg-success"><i class="bi bi-patch-check"></i> Terverifikasi</span>@else<span class="badge text-bg-warning">Menunggu</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.companies.show', $c) }}" class="btn btn-sm btn-light" title="Detail"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="{{ route('admin.companies.verify', $c) }}" class="d-inline" @if($c->verified) data-confirm="Cabut verifikasi {{ $c->name }}? Lowongan yang dibuka akan ditutup." @endif>@csrf @method('PATCH')
                            <button class="btn btn-sm {{ $c->verified ? 'btn-outline-danger' : 'btn-success' }}">{{ $c->verified ? 'Cabut' : 'Verifikasi' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">@include('partials.empty', ['icon' => 'buildings', 'title' => 'Tidak ada perusahaan'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $companies->links() }}</div>
@endsection
