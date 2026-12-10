@extends('layouts.panel')
@section('title', 'Kelola Lowongan')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex gap-2 filter">
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari judul..." aria-label="Cari">
        <select class="form-select" name="status" aria-label="Status"><option value="">Semua status</option>@foreach (\App\Models\JobPosting::STATUSES as $k => $v)<option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>@endforeach</select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('company.postings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Lowongan</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Lowongan</th><th>Tipe</th><th>Batas</th><th class="text-center">Pelamar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($vacancies as $v)
                <tr>
                    <td><a href="{{ route('company.postings.show', $v) }}" class="fw-semibold text-dark">{{ $v->title }}</a><div class="small text-muted">{{ $v->category->name }} · {{ $v->city->name }}</div></td>
                    <td class="small">{{ $v->typeLabel() }}<div class="text-muted">{{ $v->modeLabel() }}</div></td>
                    <td class="small text-nowrap">{{ tgl($v->deadline) }}</td>
                    <td class="text-center"><span class="fw-semibold">{{ $v->applications_count }}</span>@if ($v->new_count)<span class="badge bg-danger ms-1">{{ $v->new_count }} baru</span>@endif</td>
                    <td>@include('partials.vacancy-status', ['vacancy' => $v])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('company.postings.show', $v) }}" class="btn btn-sm btn-light" title="Pelamar"><i class="bi bi-people"></i></a>
                        <a href="{{ route('company.postings.edit', $v) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('company.postings.destroy', $v) }}" class="d-inline" data-confirm="Hapus lowongan {{ $v->title }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.empty', ['icon' => 'briefcase', 'title' => 'Belum ada lowongan'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $vacancies->links() }}</div>
@endsection
