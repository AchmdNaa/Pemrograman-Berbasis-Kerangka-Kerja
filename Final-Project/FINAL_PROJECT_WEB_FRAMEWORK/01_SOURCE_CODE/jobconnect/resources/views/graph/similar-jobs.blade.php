@extends('layouts.panel')
@section('title', 'Pivot Karier')
@section('subtitle', 'Rekomendasi pekerjaan alternatif personal berdasarkan skill dimiliki, rantai prasyarat, & lowongan aktif')
@include('graph._vis')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    @include('graph._owner', ['q' => 'Q8'])
    <span class="small text-muted">Skor kesiapan = (skill siap × 1 + skill siap upskill via prasyarat × 0,5) ÷ total skill pekerjaan.</span>
</div>
@if ($error)
    @include('partials.graph-error')
@elseif ($profile->skills_count === 0)
    <div class="alert alert-info">Kamu belum mengisi skill. <a href="{{ route('seeker.profile.edit') }}#skill">Tambahkan skill</a> untuk melihat rekomendasi pivot karier.</div>
@else
    <div class="row g-4">
        <div class="col-xl-6">
            @forelse ($result['rows'] as $r)
                <div class="card mb-3"><div class="card-body d-flex gap-3 align-items-start">
                    <div class="score-ring" style="--p: {{ $r['skor_kesiapan'] }}"><span>{{ $r['skor_kesiapan'] }}%</span></div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="fw-bold">{{ $r['pekerjaan'] }}</span>
                            <span class="badge text-bg-light border">{{ \App\Models\JobCategory::LEVELS[$r['level']] ?? $r['level'] }}</span>
                            <span class="badge {{ $r['kategori'] === 'Hidden Pivot' ? 'text-bg-primary' : ($r['kategori'] === 'Siap Transisi' ? 'text-bg-success' : 'text-bg-secondary') }}">{{ $r['kategori'] }}</span>
                        </div>
                        <div class="small text-muted mt-1">{{ $r['lowongan_aktif'] }} lowongan aktif · rata-rata gaji {{ rupiah($r['rata_gaji']) }} · {{ $r['blocker'] }} blocker</div>
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            @foreach ($r['skill_siap'] as $s)<span class="skill-chip ok" title="Sudah memenuhi level target"><i class="bi bi-check-circle-fill"></i> {{ $s }}</span>@endforeach
                            @foreach ($r['skill_upskill'] as $s)<span class="skill-chip" style="background:#fef3c7;color:#92400e;border-color:#fde68a" title="Siap dipelajari (prasyarat sudah dikuasai atau level parsial)"><i class="bi bi-arrow-up-circle"></i> {{ $s }}</span>@endforeach
                            @foreach ($r['skill_blocker'] as $s)<span class="skill-chip miss req" title="Belum ada skill maupun prasyaratnya"><i class="bi bi-x-circle"></i> {{ $s }}</span>@endforeach
                        </div>
                        <div class="mt-2 small"><a href="{{ route('jobs.index', ['category' => \Illuminate\Support\Str::slug($r['pekerjaan'])]) }}">Lihat lowongan</a> · <a href="{{ route('seeker.skill-gap', ['pekerjaan' => $r['id']]) }}">Skill gap &amp; kursus</a></div>
                    </div>
                </div></div>
            @empty
                <div class="card">@include('partials.empty', ['title' => 'Belum ada rekomendasi pivot karier'])</div>
            @endforelse
        </div>
        <div class="col-xl-6">
            @include('partials.graph-panel', ['title' => 'Graph kesiapan pivot karier (5 teratas)', 'id' => 'g-mirip', 'height' => 480])
            <div class="small text-muted"><span class="legend-dot" style="background:#0f172a"></span>Talenta <span class="legend-dot ms-2" style="background:#7c3aed"></span>Pekerjaan <span class="legend-dot ms-2" style="background:#16a34a"></span>Skill siap <span class="legend-dot ms-2" style="background:#dc2626"></span>Perlu upskill / blocker</div>
        </div>
    </div>
@endif
@endsection
