@extends('layouts.panel')
@section('title', 'Skill Gap & Kursus')
@section('subtitle', 'Skill yang perlu ditingkatkan untuk pekerjaan target, beserta kursus termurah dan sertifikasi terkait')
@include('graph._vis')
@section('content')
<form method="GET" class="card mb-4 filter">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6"><label class="form-label small" for="pekerjaan">Pekerjaan target</label>
            <select class="form-select" id="pekerjaan" name="pekerjaan" onchange="this.form.submit()">@foreach ($jobs as $j)<option value="{{ $j->id }}" @selected($j->id === $target->id)>{{ $j->name }} ({{ $j->levelLabel() }})</option>@endforeach</select></div>
        <div class="col-md-6 text-md-end">@include('graph._owner', ['q' => 'Q2']) <span class="small text-muted ms-2">Level target posisi ini: <strong>{{ $targetLevel }}</strong></span></div>
    </div>
</form>
@if ($error)
    @include('partials.graph-error')
@else
    @php($rows = $result['rows'])
    @php($total = collect($rows)->sum(fn ($r) => $r['kursus']['harga'] ?? 0))
    <div class="row g-4">
        <div class="col-xl-7">
            @if (empty($rows))
                <div class="card"><div class="card-body text-center py-5"><i class="bi bi-trophy display-5 text-success"></i><div class="fw-bold mt-2">Kamu sudah memenuhi semua skill untuk {{ $target->name }}!</div><a href="{{ route('jobs.index', ['category' => $target->slug]) }}" class="btn btn-primary mt-3">Cari lowongan {{ $target->name }}</a></div></div>
            @else
                <div class="alert alert-light border d-flex flex-wrap gap-3 small">
                    <span><strong>{{ count($rows) }}</strong> skill perlu ditingkatkan</span>
                    <span><strong>{{ collect($rows)->where('jenis', 'essential')->count() }}</strong> di antaranya skill inti</span>
                    <span>Estimasi biaya kursus termurah: <strong>{{ $total ? rupiah($total) : 'Gratis' }}</strong></span>
                </div>
                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Skill</th><th>Level</th><th>Kursus termurah</th><th>Sertifikasi</th></tr></thead>
                            <tbody>
                            @foreach ($rows as $r)
                                <tr>
                                    <td><div class="fw-semibold">{{ $r['skill'] }}</div><span class="badge {{ $r['jenis'] === 'essential' ? 'text-bg-danger' : 'text-bg-light border' }}">{{ $r['jenis'] === 'essential' ? 'Inti' : 'Opsional' }}</span>
                                        @isset($r['sumber'])<span class="badge text-bg-light border" title="Sumber relasi pekerjaan–skill">{{ $r['sumber'] === 'kurasi' ? 'Kurasi tim' : $r['sumber'] }}</span>@endisset
                                        @if ($r['prasyarat_belum'])<div class="small text-muted mt-1">Pelajari dulu: {{ implode(', ', $r['prasyarat_belum']) }}</div>@endif</td>
                                    <td class="text-nowrap small">@include('partials.skill-level', ['level' => $r['level_sekarang'], 'min' => $r['level_target']])<div class="text-muted">{{ $r['level_sekarang'] }} → {{ $r['level_target'] }}</div></td>
                                    <td class="small">
                                        @if ($r['kursus'])
                                            <div class="fw-semibold">{{ $r['kursus']['nama'] }}</div>
                                            <div class="text-muted">{{ $r['kursus']['penyedia'] }} · {{ ucfirst($r['kursus']['tipe']) }} · ★ {{ $r['kursus']['rating'] }}</div>
                                            <span class="badge {{ $r['kursus']['harga'] ? 'bg-primary-soft' : 'text-bg-success' }}">{{ $r['kursus']['harga'] ? rupiah($r['kursus']['harga']) : 'Gratis' }}</span>
                                        @else<span class="text-muted">Belum ada kursus</span>@endif
                                    </td>
                                    <td class="small">@forelse ($r['sertifikasi'] as $c)<div><i class="bi bi-patch-check text-primary"></i> {{ $c }}</div>@empty<span class="text-muted">-</span>@endforelse</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-xl-5">@include('partials.graph-panel', ['title' => 'Graph skill gap', 'id' => 'g-gap', 'height' => 480])</div>
    </div>
@endif
@endsection
