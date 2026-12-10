@extends('layouts.panel')
@section('title', 'Lamaran Saya')
@section('content')
<ul class="nav nav-pills mb-3 flex-nowrap overflow-auto">
    <li class="nav-item"><a class="nav-link {{ ! $status ? 'active' : '' }}" href="{{ route('seeker.applications.index') }}">Semua</a></li>
    @foreach (\App\Models\Application::STATUSES as $k => $v)
        <li class="nav-item"><a class="nav-link text-nowrap {{ $status === $k ? 'active' : '' }}" href="{{ route('seeker.applications.index', ['status' => $k]) }}">{{ $v }}</a></li>
    @endforeach
</ul>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Posisi</th><th>Tanggal melamar</th><th>Status</th><th>Update terakhir</th><th></th></tr></thead>
            <tbody>
            @forelse ($applications as $a)
                <tr>
                    <td class="small font-monospace">{{ $a->code }}</td>
                    <td><div class="d-flex gap-2 align-items-center">@include('partials.company-logo', ['company' => $a->jobPosting->company, 'size' => 'sm'])<div><div class="fw-semibold">{{ $a->jobPosting->title }}</div><div class="small text-muted">{{ $a->jobPosting->company->name }}</div></div></div></td>
                    <td class="small text-nowrap">{{ tgl($a->applied_at, 'd M Y H:i') }}</td>
                    <td>@include('partials.status-badge', ['status' => $a->status])</td>
                    <td class="small text-muted text-nowrap">{{ $a->updated_at->diffForHumans() }}</td>
                    <td class="text-end"><a href="{{ route('seeker.applications.show', $a) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.empty', ['icon' => 'send', 'title' => 'Belum ada lamaran'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
