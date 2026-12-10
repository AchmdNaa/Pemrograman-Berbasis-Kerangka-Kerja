@extends('layouts.panel')
@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan aktivitas JobConnect')
@section('content')
<div class="row g-3 mb-4">
    @foreach ([['seekers', 'Pencari kerja', 'person-workspace', '#4f46e5', '#e0e7ff'], ['companies', 'Perusahaan', 'buildings', '#0d9488', '#ccfbf1'], ['pending', 'Menunggu verifikasi', 'hourglass-split', '#d97706', '#fef3c7'], ['vacancies', 'Lowongan aktif', 'briefcase', '#0284c7', '#e0f2fe'], ['applications', 'Total lamaran', 'send', '#7c3aed', '#ede9fe'], ['accepted', 'Diterima kerja', 'trophy', '#16a34a', '#dcfce7']] as [$k, $lbl, $ic, $c, $bg])
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card h-100"><div class="card-body">
                <span class="icon mb-2" style="background: {{ $bg }}; color: {{ $c }}"><i class="bi bi-{{ $ic }}"></i></span>
                <div class="num">{{ number_format($stats[$k], 0, ',', '.') }}</div><div class="lbl">{{ $lbl }}</div>
            </div></div>
        </div>
    @endforeach
</div>
<div class="row g-4 mb-4">
    <div class="col-xl-8"><div class="card h-100"><div class="card-header"><i class="bi bi-graph-up"></i> Lamaran masuk 14 hari terakhir</div><div class="card-body"><canvas id="chartDaily" height="110"></canvas></div></div></div>
    <div class="col-xl-4"><div class="card h-100"><div class="card-header"><i class="bi bi-pie-chart"></i> Status lamaran</div><div class="card-body"><canvas id="chartStatus" height="220"></canvas></div></div></div>
</div>
<div class="row g-4">
    <div class="col-xl-4"><div class="card h-100"><div class="card-header"><i class="bi bi-bar-chart"></i> Lowongan aktif per industri</div><div class="card-body"><canvas id="chartCategory" height="260"></canvas></div></div></div>
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-hourglass-split"></i> Perlu verifikasi</span><a href="{{ route('admin.companies.index', ['status' => 'pending']) }}" class="small fw-normal">Lihat semua</a></div>
            <ul class="list-group list-group-flush">
                @forelse ($pendingCompanies as $c)
                    <li class="list-group-item d-flex gap-2 align-items-center">
                        @include('partials.company-logo', ['company' => $c, 'size' => 'sm'])
                        <div class="flex-grow-1 small"><a href="{{ route('admin.companies.show', $c) }}" class="fw-semibold text-dark">{{ $c->name }}</a><div class="text-muted">{{ $c->city?->name }} · {{ $c->created_at->diffForHumans() }}</div></div>
                        <form method="POST" action="{{ route('admin.companies.verify', $c) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Verifikasi</button></form>
                    </li>
                @empty
                    <li class="list-group-item small text-muted text-center py-4"><i class="bi bi-check2-circle"></i> Semua perusahaan sudah diverifikasi.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-person-plus"></i> Pengguna terbaru</span><a href="{{ route('admin.users.index') }}" class="small fw-normal">Kelola</a></div>
            <ul class="list-group list-group-flush">
                @foreach ($latestUsers as $u)
                    <li class="list-group-item d-flex gap-2 align-items-center small">
                        <span class="avatar">{{ mb_substr($u->name, 0, 1) }}</span>
                        <div class="flex-grow-1"><div class="fw-semibold">{{ $u->name }}</div><div class="text-muted">{{ $u->email }}</div></div>
                        <span class="badge bg-primary-soft">{{ $u->roleLabel() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/chartjs/chart.umd.min.js') }}"></script>
<script>
    const daily = @json($chart);
    const status = @json($statusChart);
    const category = @json($industryChart);
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    new Chart(document.getElementById('chartDaily'), {
        type: 'line',
        data: { labels: daily.map(d => d.label), datasets: [{ label: 'Lamaran', data: daily.map(d => d.total), borderColor: '#0d9488', backgroundColor: 'rgba(13,148,136,.12)', fill: true, tension: .35, pointRadius: 3 }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: { labels: status.map(s => s.label), datasets: [{ data: status.map(s => s.total), backgroundColor: ['#64748b', '#0ea5e9', '#f59e0b', '#16a34a', '#dc2626', '#334155'] }] },
        options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }, cutout: '62%' }
    });
    new Chart(document.getElementById('chartCategory'), {
        type: 'bar',
        data: { labels: category.map(c => c.label), datasets: [{ data: category.map(c => c.total), backgroundColor: '#14b8a6', borderRadius: 6 }] },
        options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } } }
    });
</script>
@endpush
