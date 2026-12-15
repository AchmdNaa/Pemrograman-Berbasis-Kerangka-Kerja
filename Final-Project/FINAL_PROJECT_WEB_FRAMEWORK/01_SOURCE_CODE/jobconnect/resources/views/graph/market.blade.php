@extends('layouts.panel')
@section('title', 'Dashboard Pasar Kerja')
@section('subtitle', 'Analitik graph Neo4j: skill dicari, skill langka, skill strategis, dan pelatihan pembuka lowongan')
@include('graph._vis')
@section('content')
@php($anyError = $q3['error'] ?? $q4['error'] ?? null)
@if ($anyError && ! $q3['result'])
    @include('partials.graph-error', ['error' => $anyError])
@else
<div class="row g-4">
    {{-- Q3 --}}
    <div class="col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i class="bi bi-buildings"></i> Skill paling dicari per industri @include('graph._owner', ['q' => 'Q3'])</span>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="skill" value="{{ $skill }}">
                    <select name="industri" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Industri"><option value="">Semua industri</option>@foreach ($industries as $id => $n)<option value="{{ $id }}" @selected($industry === $id)>{{ $n }}</option>@endforeach</select>
                </form>
            </div>
            <div class="card-body">
                @if ($q3['error'])<div class="text-muted small">{{ $q3['error'] }}</div>@else
                <div class="row g-3">
                    @foreach ($q3['result']['rows'] as $r)
                        <div class="col-md-6">
                            <div class="border rounded-3 p-2 h-100">
                                <div class="fw-semibold small mb-1">{{ $r['industri'] }} <span class="text-muted fw-normal">· {{ $r['sektor'] }}</span></div>
                                @php($max = max(1, $r['top_skill'][0]['lowongan'] ?? 1))
                                @foreach ($r['top_skill'] as $s)
                                    <div class="d-flex align-items-center gap-2 small"><span style="width: 120px" class="text-truncate">{{ $s['skill'] }}</span>
                                        <div class="progress flex-grow-1" style="height: 8px"><div class="progress-bar" style="width: {{ $s['lowongan'] / $max * 100 }}%; background: var(--jc)"></div></div>
                                        <span class="text-muted" style="width: 24px; text-align: right">{{ $s['lowongan'] }}</span></div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
            @if ($q3['result'])<div class="card-footer bg-white"><details><summary class="small fw-semibold"><i class="bi bi-code-slash"></i> Kueri Cypher</summary><pre class="cypher mt-2">{{ $q3['result']['cypher'] }}</pre></details></div>@endif
        </div>
    </div>
    {{-- Q4 --}}
    <div class="col-xl-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-gem"></i> Skill paling langka @include('graph._owner', ['q' => 'Q4'])</div>
            @if ($q4['error'])<div class="card-body text-muted small">{{ $q4['error'] }}</div>@else
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Skill</th><th class="text-end" title="Jumlah lowongan aktif di JobConnect">Permintaan lokal</th><th class="text-end">Pasokan</th><th class="text-end">Rasio</th></tr></thead>
                <tbody>@foreach ($q4['result']['rows'] as $r)<tr><td class="small fw-semibold">{{ $r['skill'] }}<div class="text-muted fw-normal">{{ \App\Models\Skill::CATEGORIES[$r['kategori']] ?? $r['kategori'] }} · level ≥ {{ $r['level_rata'] }}@if (! empty($r['permintaan_global'])) · <span title="Persentil permintaan global dari O*NET 31.0">global P{{ $r['permintaan_global'] }}</span>@endif</div></td><td class="text-end">{{ $r['permintaan'] }}</td><td class="text-end">{{ $r['pasokan'] }}</td><td class="text-end"><span class="badge {{ $r['rasio_kelangkaan'] >= 2 ? 'text-bg-danger' : ($r['rasio_kelangkaan'] >= 1 ? 'text-bg-warning' : 'text-bg-light border') }}">{{ $r['rasio_kelangkaan'] }}</span></td></tr>@endforeach</tbody>
            </table></div>
            <div class="card-footer bg-white"><details><summary class="small fw-semibold"><i class="bi bi-code-slash"></i> Kueri Cypher</summary><pre class="cypher mt-2">{{ $q4['result']['cypher'] }}</pre></details></div>
            @endif
        </div>
    </div>
    {{-- Q7 --}}
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center"><span><i class="bi bi-star"></i> Skill paling strategis @include('graph._owner', ['q' => 'Q7'])</span>
                @if ($q7['result'])<span class="badge {{ $q7['result']['engine'] === 'GDS' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $q7['result']['engine'] === 'GDS' ? 'PageRank (GDS)' : 'Cypher' }}</span>@endif</div>
            @if ($q7['error'])<div class="card-body text-muted small">{{ $q7['error'] }}</div>@else
            <div class="card-body"><canvas id="chartQ7" height="230"></canvas></div>
            <div class="card-footer bg-white"><details><summary class="small fw-semibold"><i class="bi bi-code-slash"></i> Kueri Cypher</summary><pre class="cypher mt-2">{{ $q7['result']['cypher'] }}</pre></details></div>
            @endif
        </div>
    </div>
    {{-- Q6 --}}
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i class="bi bi-mortarboard"></i> Pelatihan skill pembuka lowongan @include('graph._owner', ['q' => 'Q6'])</span>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="industri" value="{{ $industry }}">
                    <select name="skill" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Skill"><option value="">Semua skill</option>@foreach ($skills as $id => $n)<option value="{{ $id }}" @selected($skill === $id)>{{ $n }}</option>@endforeach</select>
                </form>
            </div>
            @if ($q6['error'])<div class="card-body text-muted small">{{ $q6['error'] }}</div>@else
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Skill &amp; Kursus</th><th class="text-end">Lowongan</th><th class="text-end">Peserta</th><th class="text-end">Estimasi &amp; Rekomendasi</th></tr></thead>
                <tbody>@forelse ($q6['result']['rows'] as $r)
                    <tr>
                        <td class="small fw-semibold">
                            {{ $r['skill'] }} <span class="text-muted fw-normal">· target lvl {{ $r['level_target'] }}</span>
                            <div class="text-muted fw-normal">{{ $r['kursus'] ?? 'Belum ada kursus memadai' }}</div>
                        </td>
                        <td class="text-end" title="{{ implode(', ', $r['lowongan_terbuka'] ?? []) }}">{{ $r['n_lowongan'] }}</td>
                        <td class="text-end" title="{{ implode(', ', $r['peserta'] ?? []) }}">{{ $r['n_peserta'] }}</td>
                        <td class="text-end small">
                            <div class="fw-semibold">{{ $r['total_biaya'] === null ? '-' : ($r['total_biaya'] === 0 ? 'Gratis' : rupiah($r['total_biaya'])) }}</div>
                            <span class="badge {{ $r['rekomendasi'] === 'Prioritaskan untuk didanai' ? 'text-bg-success' : ($r['rekomendasi'] === 'Buat program pelatihan baru' ? 'text-bg-danger' : 'text-bg-light border') }}">{{ $r['rekomendasi'] }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center small text-muted py-3">Tidak ada lowongan tanpa kandidat siap untuk skill ini.</td></tr>
                @endforelse</tbody>
            </table></div>
            <div class="card-footer bg-white"><details><summary class="small fw-semibold"><i class="bi bi-code-slash"></i> Kueri Cypher</summary><pre class="cypher mt-2">{{ $q6['result']['cypher'] }}</pre></details></div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection
@push('scripts')
@if ($q7['result'] ?? null)
<script src="{{ asset('assets/chartjs/chart.umd.min.js') }}"></script>
<script>
    const q7 = @json($q7['result']['rows']);
    new Chart(document.getElementById('chartQ7'), {
        type: 'bar',
        data: { labels: q7.map(r => r.skill), datasets: [{ label: 'Skor', data: q7.map(r => r.skor), backgroundColor: '#14b8a6', borderRadius: 6 }] },
        options: { indexAxis: 'y', plugins: { legend: { display: false }, tooltip: { callbacks: { afterLabel: c => `${q7[c.dataIndex].lowongan} lowongan · membuka: ${q7[c.dataIndex].membuka_skill.join(', ') || '-'}` } } }, scales: { x: { beginAtZero: true } } }
    });
</script>
@endif
@endpush
