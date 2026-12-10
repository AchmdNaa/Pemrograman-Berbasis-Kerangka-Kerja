@extends('layouts.panel')
@section('title', 'Graph Explorer')
@section('subtitle', 'Jelajahi subgraf Neo4j beserta kueri Cypher-nya')
@include('graph._vis')
@section('content')
<div class="row g-4">
    <div class="col-xl-3">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-database"></i> Isi graph</div>
            <div class="card-body small">
                @if ($stats)
                    <div class="d-flex justify-content-between"><span>Node</span><strong>{{ number_format($stats['nodes']) }}</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>Relasi</span><strong>{{ number_format($stats['relationships']) }}</strong></div>
                    <details><summary>Per label &amp; tipe relasi</summary>
                        <table class="table table-sm mt-2 mb-0">@foreach ($stats['labels'] as $l)<tr><td>:{{ $l['label'] }}</td><td class="text-end">{{ $l['jumlah'] }}</td></tr>@endforeach</table>
                        <table class="table table-sm mt-2 mb-0">@foreach ($stats['types'] as $t)<tr><td>{{ $t['tipe'] }}</td><td class="text-end">{{ $t['jumlah'] }}</td></tr>@endforeach</table>
                    </details>
                @else
                    <div class="text-muted">Neo4j tidak tersedia.</div>
                @endif
                <form method="POST" action="{{ route('admin.graph.sync') }}" class="mt-3" data-confirm="Hapus isi Neo4j lalu muat ulang semua data dari MySQL?" data-once>@csrf
                    <button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-arrow-repeat"></i> Sinkron penuh MySQL → Neo4j</button>
                </form>
                <div class="text-muted mt-2" style="font-size:.75rem">Sama dengan <code>php artisan graph:sync</code></div>
            </div>
        </div>
        <div class="list-group">
            @foreach ($presets as $key => $p)
                <a href="{{ route('admin.explorer', ['preset' => $key]) }}" class="list-group-item list-group-item-action {{ $preset === $key ? 'active' : '' }}">{{ $p['judul'] }}</a>
            @endforeach
        </div>
    </div>
    <div class="col-xl-9">
        @if ($options->isNotEmpty())
            <form method="GET" class="card mb-3 filter"><div class="card-body py-2 d-flex gap-2 align-items-center">
                <input type="hidden" name="preset" value="{{ $preset }}">
                <label class="small text-muted text-nowrap" for="id">{{ ucfirst($presets[$preset]['param']) }}</label>
                <select class="form-select form-select-sm" id="id" name="id" onchange="this.form.submit()">@foreach ($options as $oid => $n)<option value="{{ $oid }}" @selected($oid === $id)>{{ $n }}</option>@endforeach</select>
            </div></form>
        @endif
        @if ($error)
            @include('partials.graph-error')
        @else
            @include('partials.graph-panel', ['title' => $presets[$preset]['judul'] . ' · ' . count($result['rows']) . ' relasi', 'id' => 'g-explorer', 'height' => 620])
            <div class="small text-muted d-flex flex-wrap gap-3">
                @foreach (['Talenta' => '#0f172a', 'Lowongan' => '#4f46e5', 'Pekerjaan' => '#0d9488', 'Skill' => '#16a34a', 'Kursus' => '#d97706', 'Sertifikasi' => '#9333ea', 'Perusahaan' => '#0891b2', 'Industri' => '#334155', 'Kota' => '#64748b', 'Pendidikan' => '#a16207'] as $l => $c)<span><span class="legend-dot" style="background: {{ $c }}"></span>{{ $l }}</span>@endforeach
            </div>
        @endif
    </div>
</div>
@endsection
