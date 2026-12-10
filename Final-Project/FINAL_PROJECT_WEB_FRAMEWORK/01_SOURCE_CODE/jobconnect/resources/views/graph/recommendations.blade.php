@extends('layouts.panel')
@section('title', 'Rekomendasi Lowongan')
@section('subtitle', 'Diurutkan dari persentase kecocokan skill tertinggi')
@include('graph._vis')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    @include('graph._owner', ['q' => 'Q1'])
    <span class="small text-muted">Skor = (skill wajib × 2 + skill opsional × 1) yang memenuhi level minimum, dibagi total bobot.</span>
</div>
@if ($error)
    @include('partials.graph-error')
@elseif ($profile->skills_count === 0)
    <div class="alert alert-info">Kamu belum mengisi skill. <a href="{{ route('seeker.profile.edit') }}#skill">Tambahkan skill</a> untuk mendapatkan rekomendasi.</div>
@else
    <div class="row g-4">
        <div class="col-xl-7">
            @forelse ($result['rows'] as $r)
                <div class="card mb-3">
                    <div class="card-body d-flex gap-3">
                        <div class="score-ring" style="--p: {{ $r['skor'] }}"><span>{{ $r['skor'] }}%</span></div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between gap-2">
                                <div class="min-w-0">
                                    <a href="{{ route('jobs.show', $r['slug']) }}" class="fw-bold text-dark">{{ $r['judul'] }}</a>
                                    <div class="small text-muted">{{ $r['perusahaan'] }} · {{ $r['kota'] }} @if ($r['satu_kota'])<span class="badge bg-primary-soft">sekota</span>@endif</div>
                                </div>
                                @if (in_array($r['id'], $appliedIds))<span class="badge text-bg-success align-self-start">Sudah melamar</span>@endif
                            </div>
                            <div class="small fw-semibold mt-1">{{ $r['gaji_min'] || $r['gaji_max'] ? rupiah($r['gaji_min']) . ' – ' . rupiah($r['gaji_max']) : 'Gaji dirahasiakan' }}</div>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach ($r['skill_cocok'] as $s)<span class="skill-chip ok"><i class="bi bi-check-circle-fill"></i> {{ $s }}</span>@endforeach
                                @foreach ($r['skill_kurang'] as $s)<span class="skill-chip miss {{ $s['wajib'] ? 'req' : '' }}" title="Butuh level {{ $s['butuh'] }}, kamu {{ $s['punya'] }}"><i class="bi bi-x-circle"></i> {{ $s['nama'] }} <small>{{ $s['punya'] }}/{{ $s['butuh'] }}</small></span>@endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">@include('partials.empty', ['title' => 'Belum ada lowongan yang cocok'])</div>
            @endforelse
        </div>
        <div class="col-xl-5">
            @include('partials.graph-panel', ['title' => 'Graph kecocokan (5 teratas)', 'id' => 'g-rekom', 'height' => 520])
            <div class="small text-muted"><span class="legend-dot" style="background:#0f172a"></span>Talenta <span class="legend-dot ms-2" style="background:#4f46e5"></span>Lowongan <span class="legend-dot ms-2" style="background:#16a34a"></span>Skill dimiliki <span class="legend-dot ms-2" style="background:#dc2626"></span>Skill kurang</div>
        </div>
    </div>
@endif
@endsection
