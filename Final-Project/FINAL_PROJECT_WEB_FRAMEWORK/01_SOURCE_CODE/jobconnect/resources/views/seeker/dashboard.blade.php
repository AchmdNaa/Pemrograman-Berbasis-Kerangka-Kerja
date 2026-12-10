@extends('layouts.panel')
@section('title', 'Dashboard')
@section('subtitle', 'Halo, ' . auth()->user()->name . '! Pantau lamaran dan rekomendasi kariermu di sini.')
@section('content')
@php($pct = $profile->completeness())
@if ($pct < 100)
    <div class="card mb-4 border-start border-4 border-warning">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            <i class="bi bi-person-exclamation fs-2 text-warning"></i>
            <div class="flex-grow-1">
                <div class="fw-semibold">Profil kamu baru {{ $pct }}% lengkap</div>
                <div class="progress mt-1" style="height: 8px"><div class="progress-bar bg-warning" style="width: {{ $pct }}%"></div></div>
            </div>
            <a href="{{ route('seeker.profile.edit') }}" class="btn btn-warning btn-sm">Lengkapi profil</a>
        </div>
    </div>
@endif

<div class="row g-3 mb-4">
    @foreach ([['total', 'Total lamaran', 'send', '#0d9488', '#ccfbf1'], ['process', 'Dikirim / diproses', 'hourglass-split', '#0284c7', '#e0f2fe'], ['interview', 'Wawancara', 'people', '#d97706', '#fef3c7'], ['accepted', 'Diterima', 'trophy', '#16a34a', '#dcfce7']] as [$k, $lbl, $ic, $c, $bg])
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <span class="icon" style="background: {{ $bg }}; color: {{ $c }}"><i class="bi bi-{{ $ic }}"></i></span>
                <div><div class="num">{{ $stats[$k] }}</div><div class="lbl">{{ $lbl }}</div></div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-stars text-primary"></i> 3 lowongan paling cocok untukmu</span><a href="{{ route('seeker.recommendations') }}" class="small fw-normal">Lihat semua rekomendasi</a></div>
            <div class="card-body">
                @if ($graphError)
                    <div class="text-muted small"><i class="bi bi-cloud-slash"></i> {{ $graphError }}</div>
                @elseif ($recommendations->isEmpty())
                    <div class="text-muted small">Belum ada lowongan yang cocok. Tambahkan skill di profil.</div>
                @else
                    <div class="row g-3">
                        @foreach ($recommendations as $r)
                            <div class="col-md-4">
                                <a href="{{ route('jobs.show', $r['slug']) }}" class="d-block border rounded-3 p-3 h-100 text-dark job-card">
                                    <div class="d-flex gap-2 align-items-center mb-2">
                                        <div class="score-ring" style="--p: {{ $r['skor'] }}"><span>{{ $r['skor'] }}%</span></div>
                                        <div class="min-w-0"><div class="fw-semibold small text-truncate">{{ $r['judul'] }}</div><div class="small text-muted text-truncate">{{ $r['perusahaan'] }}</div></div>
                                    </div>
                                    @if ($r['skill_kurang'])
                                        <div class="small text-muted">Skill kurang:</div>
                                        <div class="d-flex flex-wrap gap-1">@foreach (array_slice($r['skill_kurang'], 0, 3) as $s)<span class="skill-chip miss">{{ $s['nama'] }}</span>@endforeach</div>
                                    @else
                                        <div class="small text-success"><i class="bi bi-check-circle"></i> Semua skill terpenuhi</div>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @php($gap = collect($recommendations)->pluck('skill_kurang')->flatten(1)->pluck('nama')->countBy()->sortDesc()->keys()->take(5))
                    @if ($gap->isNotEmpty())
                        <div class="mt-3 p-3 rounded-3 bg-light small">
                            <i class="bi bi-bar-chart-steps text-primary"></i> <strong>Skill gap singkat:</strong> tingkatkan
                            @foreach ($gap as $g)<span class="fw-semibold">{{ $g }}</span>{{ $loop->last ? '' : ', ' }}@endforeach
                            untuk membuka lebih banyak peluang. <a href="{{ route('seeker.skill-gap') }}">Lihat kursus yang disarankan →</a>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-clock-history"></i> Status lamaran terbaru</span><a href="{{ route('seeker.applications.index') }}" class="small fw-normal">Lihat semua</a></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Posisi</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($recent as $a)
                        <tr>
                            <td><div class="fw-semibold">{{ $a->jobPosting->title }}</div><div class="small text-muted">{{ $a->jobPosting->company->name }}</div></td>
                            <td class="small text-nowrap">{{ tgl($a->applied_at) }}</td>
                            <td>@include('partials.status-badge', ['status' => $a->status])</td>
                            <td class="text-end"><a href="{{ route('seeker.applications.show', $a) }}" class="btn btn-sm btn-light">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">@include('partials.empty', ['icon' => 'send', 'title' => 'Belum ada lamaran', 'text' => 'Mulai dari lowongan yang paling cocok di atas.'])</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-calendar-event"></i> Jadwal wawancara</div>
            <div class="card-body">
                @forelse ($upcoming as $a)
                    <div class="d-flex gap-3 {{ $loop->last ? '' : 'mb-3 pb-3 border-bottom' }}">
                        <div class="text-center rounded-3 bg-primary-soft px-2 py-1" style="min-width: 56px"><div class="fw-800 fs-5 lh-1">{{ $a->interview_at->format('d') }}</div><div class="small">{{ $a->interview_at->translatedFormat('M') }}</div></div>
                        <div class="small"><div class="fw-semibold">{{ $a->jobPosting->title }}</div><div class="text-muted">{{ $a->jobPosting->company->name }}</div><div><i class="bi bi-clock"></i> {{ $a->interview_at->format('H:i') }} WIB · {{ $a->interview_location }}</div></div>
                    </div>
                @empty
                    <div class="text-muted small text-center py-3">Tidak ada jadwal wawancara.</div>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-lightning"></i> Skill saya</span><a href="{{ route('seeker.profile.edit') }}#skill" class="small fw-normal">Ubah</a></div>
            <div class="card-body small">
                <div class="fw-semibold">{{ $profile->headline ?: '— belum diisi —' }}</div>
                <div class="text-muted mb-2">{{ $profile->education?->name }} · {{ $profile->city?->name }}</div>
                @forelse ($profile->skills->take(10) as $s)
                    <div class="d-flex justify-content-between align-items-center py-1"><span>{{ $s->name }}</span>@include('partials.skill-level', ['level' => $s->pivot->level])</div>
                @empty
                    <div class="text-danger"><i class="bi bi-exclamation-circle"></i> Belum ada skill.</div>
                @endforelse
                <div class="mt-2 text-muted"><i class="bi bi-bookmark"></i> {{ $stats['saved'] }} lowongan tersimpan</div>
            </div>
        </div>
    </div>
</div>
@endsection
