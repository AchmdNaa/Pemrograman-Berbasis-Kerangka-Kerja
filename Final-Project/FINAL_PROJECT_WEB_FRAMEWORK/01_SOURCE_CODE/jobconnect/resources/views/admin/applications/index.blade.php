@extends('layouts.panel')
@section('title', 'Data Lamaran')
@section('content')
<form method="GET" class="card mb-3 filter">
    <div class="card-body row g-2">
        <div class="col-md-4"><input class="form-control" name="q" value="{{ $filters['q'] }}" placeholder="Kode, pelamar, atau lowongan" aria-label="Cari"></div>
        <div class="col-md-3"><select class="form-select" name="company" aria-label="Perusahaan"><option value="">Semua perusahaan</option>@foreach ($companies as $id => $n)<option value="{{ $id }}" @selected($filters['company'] === $id)>{{ $n }}</option>@endforeach</select></div>
        <div class="col-md-3"><select class="form-select" name="status" aria-label="Status"><option value="">Semua status</option>@foreach (\App\Models\Application::STATUSES as $k => $v)<option value="{{ $k }}" @selected($filters['status'] === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button></div>
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Pelamar</th><th>Lowongan</th><th>Perusahaan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($applications as $a)
                <tr>
                    <td class="small font-monospace">{{ $a->code }}</td>
                    <td class="small fw-semibold">{{ $a->seeker->user->name }}</td>
                    <td class="small">{{ $a->jobPosting->title }}</td>
                    <td class="small">{{ $a->jobPosting->company->name }}</td>
                    <td class="small text-nowrap">{{ tgl($a->applied_at) }}</td>
                    <td>@include('partials.status-badge', ['status' => $a->status])</td>
                    <td class="text-end"><a href="{{ route('admin.applications.show', $a) }}" class="btn btn-sm btn-light">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7">@include('partials.empty', ['title' => 'Tidak ada lamaran'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
