@extends('layouts.panel')
@section('title', 'Jalur Karier')
@section('subtitle', 'Jalur tercepat dari posisi asal ke posisi impian berdasarkan jumlah skill baru yang harus dipelajari')
@include('graph._vis')
@section('content')
<form method="GET" class="card mb-4 filter">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label small" for="asal">Posisi asal</label>
            <select class="form-select" id="asal" name="asal">@foreach ($jobs as $j)<option value="{{ $j->id }}" @selected($j->id === $from->id)>{{ $j->name }} ({{ $j->levelLabel() }})</option>@endforeach</select></div>
        <div class="col-md-5"><label class="form-label small" for="tujuan">Posisi impian</label>
            <select class="form-select" id="tujuan" name="tujuan">@foreach ($jobs as $j)<option value="{{ $j->id }}" @selected($j->id === $to->id)>{{ $j->name }} ({{ $j->levelLabel() }})</option>@endforeach</select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-signpost-split"></i> Cari jalur</button></div>
    </div>
</form>
<div class="mb-3">@include('graph._owner', ['q' => 'Q5']) <span class="small text-muted ms-2">Algoritma: Dijkstra (bobot = skill baru + 1 per langkah)</span></div>
@if ($error)
    @include('partials.graph-error')
@elseif (empty($result['rows']))
    <div class="alert alert-warning"><i class="bi bi-sign-dead-end"></i> Belum ditemukan jalur dari <strong>{{ $from->name }}</strong> ke <strong>{{ $to->name }}</strong>. Coba posisi asal lain yang lebih dekat bidangnya.</div>
@else
    @php($path = $result['rows'][0])
    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card">
                <div class="card-header d-flex justify-content-between"><span><i class="bi bi-list-ol"></i> {{ count($path['langkah']) }} langkah</span><span class="small fw-normal">Total biaya: <strong>{{ $path['total_biaya'] }}</strong></span></div>
                <div class="card-body">
                    <ul class="timeline">
                        <li><span class="dot" style="background:#0f172a"><i class="bi bi-geo-alt"></i></span><strong>{{ $from->name }}</strong><div class="small text-muted">Posisi asal</div></li>
                        @foreach ($path['langkah'] as $i => $s)
                            <li>
                                <span class="dot" style="background: {{ $loop->last ? '#16a34a' : '#0d9488' }}"><i class="bi bi-{{ $loop->last ? 'flag-fill' : 'arrow-down' }}"></i></span>
                                <div class="d-flex justify-content-between"><strong>{{ $s['ke'] }}</strong><span class="badge bg-primary-soft">+{{ $s['biaya'] }}</span></div>
                                <div class="small text-muted">{{ \App\Models\JobCategory::LEVELS[$s['level']] ?? $s['level'] }}</div>
                                @if ($s['skill_baru'])<div class="d-flex flex-wrap gap-1 mt-1">@foreach ($s['skill_baru'] as $sk)<span class="skill-chip miss">{{ $sk }}</span>@endforeach</div>
                                @else<div class="small text-success">Tidak ada skill baru</div>@endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-7">@include('partials.graph-panel', ['title' => 'Graph jalur karier', 'id' => 'g-karier', 'height' => 480])</div>
    </div>
@endif
@endsection
