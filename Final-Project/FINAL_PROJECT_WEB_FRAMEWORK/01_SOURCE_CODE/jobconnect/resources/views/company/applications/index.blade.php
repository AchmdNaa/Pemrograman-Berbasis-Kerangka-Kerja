@extends('layouts.panel')
@section('title', 'Kelola Pelamar')
@section('content')
<form method="GET" class="card mb-3 filter">
    <div class="card-body row g-2">
        <div class="col-md-4"><input class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama pelamar atau kode lamaran" aria-label="Cari"></div>
        <div class="col-md-4"><select class="form-select" name="vacancy" aria-label="Lowongan"><option value="">Semua lowongan</option>@foreach ($vacancies as $v)<option value="{{ $v->id }}" @selected((int) ($filters['vacancy'] ?? 0) === $v->id)>{{ $v->title }}</option>@endforeach</select></div>
        <div class="col-md-2"><select class="form-select" name="status" aria-label="Status"><option value="">Semua status</option>@foreach (\App\Models\Application::STATUSES as $k => $v)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button></div>
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Pelamar</th><th>Lowongan</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($applications as $a)
                <tr>
                    <td class="small font-monospace">{{ $a->code }}</td>
                    <td><div class="fw-semibold">{{ $a->seeker->user->name }}</div><div class="small text-muted">{{ $a->seeker->headline }}</div></td>
                    <td class="small">{{ $a->jobPosting->title }}</td>
                    <td class="small text-nowrap">{{ tgl($a->applied_at, 'd M Y H:i') }}</td>
                    <td>@include('partials.status-badge', ['status' => $a->status])</td>
                    <td class="text-end"><a href="{{ route('company.applications.show', $a) }}" class="btn btn-sm btn-outline-primary">Tinjau</a></td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.empty', ['icon' => 'people', 'title' => 'Tidak ada pelamar yang cocok'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
