@extends('layouts.panel')
@section('title', 'Laporan')
@section('subtitle', 'Periode ' . tgl($from, 'd F Y') . ' – ' . tgl($to, 'd F Y') . ($company ? ' · ' . $company->name : ''))
@section('content')
@php($q = ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')])
<form method="GET" class="card mb-4 filter">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small" for="from">Dari tanggal</label><input type="date" class="form-control @error('from') is-invalid @enderror" id="from" name="from" value="{{ $q['from'] }}">@include('partials.error', ['name' => 'from'])</div>
        <div class="col-md-3"><label class="form-label small" for="to">Sampai tanggal</label><input type="date" class="form-control @error('to') is-invalid @enderror" id="to" name="to" value="{{ $q['to'] }}">@include('partials.error', ['name' => 'to'])</div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button></div>
        <div class="col-md-4 d-flex gap-2 justify-content-md-end">
            <a href="{{ route($routePrefix . '.download', ['format' => 'pdf'] + $q) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            <a href="{{ route($routePrefix . '.download', ['format' => 'xlsx'] + $q) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    @foreach ($summary as $label => $value)
        <div class="col-6 col-xl-3"><div class="card stat-card h-100"><div class="card-body"><div class="num">{{ $value }}</div><div class="lbl">{{ $label }}</div></div></div></div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Lamaran per status</div>
            <div class="card-body">
                <canvas id="chartStatus" height="190" class="mb-3"></canvas>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Status</th><th class="text-end">Jumlah</th><th class="text-end">%</th></tr></thead>
                    <tbody>@foreach ($byStatus as $s)<tr><td>@include('partials.status-badge', ['status' => $s['key']])</td><td class="text-end">{{ $s['jumlah'] }}</td><td class="text-end">{{ $s['persen'] }}</td></tr>@endforeach</tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-people"></i> Pelamar per {{ strtolower($perLabel) }}</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>{{ $perLabel }}</th><th class="text-end">Total</th><th class="text-end">Dikirim</th><th class="text-end">Diproses</th><th class="text-end">Wawancara</th><th class="text-end">Diterima</th><th class="text-end">Ditolak</th></tr></thead>
                    <tbody>
                    @forelse ($perCompany as $r)
                        <tr><td class="small">{{ $r['nama'] }}</td><td class="text-end fw-semibold">{{ $r['total'] }}</td><td class="text-end">{{ $r['dikirim'] }}</td><td class="text-end">{{ $r['diproses'] }}</td><td class="text-end">{{ $r['wawancara'] }}</td><td class="text-end text-success">{{ $r['diterima'] }}</td><td class="text-end text-danger">{{ $r['ditolak'] }}</td></tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted small py-4">Tidak ada lamaran pada periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-briefcase"></i> Lowongan aktif pada periode ({{ count($activePostings) }})</div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Lowongan</th>@unless ($company)<th>Perusahaan</th>@endunless<th>Kategori</th><th>Kota</th><th>Tipe</th><th>Posting</th><th>Batas</th><th class="text-end">Pelamar</th><th class="text-end">Diterima</th></tr></thead>
            <tbody>
            @forelse ($activePostings as $p)
                <tr><td class="small fw-semibold">{{ $p['judul'] }}</td>@unless ($company)<td class="small">{{ $p['perusahaan'] }}</td>@endunless<td class="small">{{ $p['kategori'] }}</td><td class="small">{{ $p['kota'] }}</td><td class="small">{{ $p['tipe'] }}</td><td class="small">{{ $p['posting'] }}</td><td class="small">{{ $p['batas'] }}</td><td class="text-end">{{ $p['pelamar'] }}</td><td class="text-end">{{ $p['diterima'] }}</td></tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted small py-4">Tidak ada lowongan aktif pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/chartjs/chart.umd.min.js') }}"></script>
<script>
    const st = @json($byStatus);
    new Chart(document.getElementById('chartStatus'), {
        type: 'bar',
        data: { labels: st.map(s => s.status), datasets: [{ data: st.map(s => s.jumlah), backgroundColor: ['#64748b', '#0ea5e9', '#f59e0b', '#16a34a', '#dc2626', '#334155'], borderRadius: 6 }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });
</script>
@endpush
