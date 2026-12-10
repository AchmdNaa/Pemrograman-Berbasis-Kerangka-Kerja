@extends('layouts.panel')
@section('title', 'Moderasi Lowongan')
@section('content')
<form method="GET" class="card mb-3 filter">
    <div class="card-body row g-2">
        <div class="col-md-3"><input class="form-control" name="q" value="{{ $filters['q'] }}" placeholder="Judul lowongan" aria-label="Cari"></div>
        <div class="col-md-3"><select class="form-select" name="company" aria-label="Perusahaan"><option value="">Semua perusahaan</option>@foreach ($companies as $id => $n)<option value="{{ $id }}" @selected($filters['company'] === $id)>{{ $n }}</option>@endforeach</select></div>
        <div class="col-md-2"><select class="form-select" name="category" aria-label="Kategori"><option value="">Semua kategori</option>@foreach ($categories as $id => $n)<option value="{{ $id }}" @selected($filters['category'] === $id)>{{ $n }}</option>@endforeach</select></div>
        <div class="col-md-2"><select class="form-select" name="status" aria-label="Status"><option value="">Semua status</option>@foreach (\App\Models\JobPosting::STATUSES as $k => $v)<option value="{{ $k }}" @selected($filters['status'] === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button></div>
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Lowongan</th><th>Perusahaan</th><th>Kategori</th><th>Batas</th><th class="text-center">Lamaran</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($vacancies as $v)
                <tr>
                    <td><a href="{{ route('jobs.show', $v) }}" target="_blank" class="fw-semibold text-dark">{{ $v->title }}</a><div class="small text-muted">{{ $v->typeLabel() }} · {{ $v->city->name }}</div></td>
                    <td class="small">{{ $v->company->name }}</td>
                    <td class="small">{{ $v->category->name }}</td>
                    <td class="small text-nowrap">{{ tgl($v->deadline) }}</td>
                    <td class="text-center">{{ $v->applications_count }}</td>
                    <td>@include('partials.vacancy-status', ['vacancy' => $v])</td>
                    <td class="text-end text-nowrap">
                        @if ($v->status === 'open')
                            <form method="POST" action="{{ route('admin.postings.status', $v) }}" class="d-inline" data-confirm="Tutup lowongan ini?">@csrf @method('PATCH')<input type="hidden" name="status" value="closed"><button class="btn btn-sm btn-outline-dark" title="Tutup"><i class="bi bi-lock"></i></button></form>
                        @elseif ($v->status === 'closed')
                            <form method="POST" action="{{ route('admin.postings.status', $v) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="open"><button class="btn btn-sm btn-outline-success" title="Buka"><i class="bi bi-unlock"></i></button></form>
                        @endif
                        <form method="POST" action="{{ route('admin.postings.destroy', $v) }}" class="d-inline" data-confirm="Hapus lowongan {{ $v->title }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">@include('partials.empty', ['icon' => 'briefcase', 'title' => 'Lowongan tidak ditemukan'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $vacancies->links() }}</div>
@endsection
