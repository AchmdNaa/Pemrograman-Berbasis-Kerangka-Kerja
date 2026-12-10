@extends('layouts.panel')
@section('title', $vacancy->title)
@section('subtitle', $vacancy->category->name . ' · ' . $vacancy->city->name)
@section('content')
<div class="card mb-4">
    <div class="card-body d-flex flex-wrap gap-3 align-items-center">
        <div class="d-flex flex-wrap gap-4 flex-grow-1 small">
            <div><div class="text-muted">Status</div>@include('partials.vacancy-status')</div>
            <div><div class="text-muted">Batas lamaran</div><strong>{{ tgl($vacancy->deadline, 'd F Y') }}</strong></div>
            <div><div class="text-muted">Gaji</div><strong>{{ $vacancy->salaryRange() }}</strong></div>
            <div><div class="text-muted">Kuota</div><strong>{{ $vacancy->quota }} orang</strong></div>
            <div><div class="text-muted">Dilihat</div><strong>{{ number_format($vacancy->views) }}×</strong></div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('jobs.show', $vacancy) }}" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-eye"></i> Pratinjau</a>
            <a href="{{ route('company.postings.candidates', $vacancy) }}" class="btn btn-sm btn-primary"><i class="bi bi-stars"></i> Kandidat terbaik</a>
            <a href="{{ route('company.postings.edit', $vacancy) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            @if ($vacancy->status === 'open')
                <form method="POST" action="{{ route('company.postings.status', $vacancy) }}" data-confirm="Tutup lowongan ini? Pelamar baru tidak dapat melamar.">@csrf @method('PATCH')<input type="hidden" name="status" value="closed"><button class="btn btn-sm btn-outline-dark"><i class="bi bi-lock"></i> Tutup</button></form>
            @else
                <form method="POST" action="{{ route('company.postings.status', $vacancy) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="open"><button class="btn btn-sm btn-success"><i class="bi bi-unlock"></i> Buka</button></form>
            @endif
        </div>
    </div>
</div>

<div class="card mb-4"><div class="card-body py-3">
    <div class="small fw-semibold text-muted mb-2">Skill yang dibutuhkan</div>
    <div class="d-flex flex-wrap gap-2">@foreach ($vacancy->skills as $skill)@include('partials.skill-chip', ['mySkills' => []])@endforeach</div>
</div></div>

<ul class="nav nav-pills mb-3 flex-nowrap overflow-auto">
    <li class="nav-item"><a class="nav-link {{ ! $status ? 'active' : '' }}" href="{{ route('company.postings.show', $vacancy) }}">Semua <span class="badge bg-light text-dark">{{ $counts->sum() }}</span></a></li>
    @foreach (\App\Models\Application::STATUSES as $k => $v)
        <li class="nav-item"><a class="nav-link text-nowrap {{ $status === $k ? 'active' : '' }}" href="{{ route('company.postings.show', [$vacancy, 'status' => $k]) }}">{{ $v }} <span class="badge bg-light text-dark">{{ $counts[$k] ?? 0 }}</span></a></li>
    @endforeach
</ul>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Pelamar</th><th>Pendidikan</th><th>Skill cocok</th><th>Melamar</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($applications as $a)
                @php($p = $a->seeker)
                @php($have = $p->skills->pluck('pivot.level', 'id'))
                @php($req = $vacancy->skills->where('pivot.is_required', true))
                @php($okCount = $req->filter(fn ($s) => ($have[$s->id] ?? 0) >= $s->pivot->min_level)->count())
                <tr>
                    <td><div class="d-flex gap-2 align-items-center"><span class="avatar">{{ mb_substr($p->user->name, 0, 1) }}</span><div><div class="fw-semibold">{{ $p->user->name }}</div><div class="small text-muted">{{ $p?->headline }}</div></div></div></td>
                    <td class="small">{{ $p->education?->name }}<div class="text-muted">{{ $p->years_experience }} th pengalaman</div></td>
                    <td class="small"><span class="fw-semibold {{ $okCount === $req->count() ? 'text-success' : '' }}">{{ $okCount }}/{{ $req->count() }}</span> skill wajib</td>
                    <td class="small text-nowrap">{{ tgl($a->applied_at) }}</td>
                    <td>@include('partials.status-badge', ['status' => $a->status])</td>
                    <td class="text-end"><a href="{{ route('company.applications.show', $a) }}" class="btn btn-sm btn-outline-primary">Tinjau</a></td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.empty', ['icon' => 'people', 'title' => 'Belum ada pelamar'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
