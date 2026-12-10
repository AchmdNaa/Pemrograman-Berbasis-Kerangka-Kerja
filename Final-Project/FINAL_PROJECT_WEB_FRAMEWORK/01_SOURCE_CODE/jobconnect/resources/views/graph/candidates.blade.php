@extends('layouts.panel')
@section('title', 'Kandidat Terbaik')
@section('subtitle', $vacancy->title . ' — talenta dengan kecocokan skill tertinggi')
@include('graph._vis')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <span class="d-flex gap-2 align-items-center">
        <a href="{{ route('company.postings.show', $vacancy) }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Kembali ke lowongan</a>
        @include('graph._owner', ['q' => 'Kebalikan Q1'])
    </span>
    <span class="small text-muted">Skor = (skill wajib × 2 + skill opsional × 1) yang memenuhi level minimum, dibagi total bobot. Kandidat dengan skill wajib lengkap didahulukan.</span>
</div>
@if ($error)
    @include('partials.graph-error')
@else
    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Kandidat</th><th class="text-center">Skor</th><th>Skill</th><th>Status</th></tr></thead>
                        <tbody>
                        @forelse ($result['rows'] as $i => $r)
                            <tr>
                                <td><div class="d-flex gap-2 align-items-center"><span class="avatar">{{ $i + 1 }}</span><div>
                                    <div class="fw-semibold">{{ $r['nama'] }}</div>
                                    <div class="small text-muted">{{ $r['tipe'] === 'fresh_graduate' ? 'Fresh graduate' : 'Profesional' }} · {{ $r['pengalaman'] }} th · {{ $r['kota'] }}
                                        @if ($r['satu_kota'])<span class="badge bg-primary-soft">sekota</span>@endif</div></div></div></td>
                                <td class="text-center"><div class="score-ring mx-auto" style="--p: {{ $r['skor'] }}"><span>{{ $r['skor'] }}%</span></div></td>
                                <td><div class="d-flex flex-wrap gap-1">
                                    @foreach ($r['skill_cocok'] as $s)<span class="skill-chip ok"><i class="bi bi-check-circle-fill"></i> {{ $s }}</span>@endforeach
                                    @foreach ($r['skill_wajib_kurang'] as $s)<span class="skill-chip miss req" title="Skill wajib belum terpenuhi"><i class="bi bi-x-circle"></i> {{ $s }}</span>@endforeach
                                </div></td>
                                <td class="small">@if ($r['status_lamaran'])@include('partials.status-badge', ['status' => $r['status_lamaran']])@else<span class="text-muted">Belum melamar</span>@endif</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">@include('partials.empty', ['icon' => 'people', 'title' => 'Belum ada talenta yang cocok'])</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            @include('partials.graph-panel', ['title' => 'Graph kandidat (6 teratas)', 'id' => 'g-kandidat', 'height' => 460])
        </div>
    </div>
@endif
@endsection
