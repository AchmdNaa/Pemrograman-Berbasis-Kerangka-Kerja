@extends('layouts.panel')
@section('title', 'Dashboard Perusahaan')
@section('subtitle', $company->name)
@section('content')
@unless ($company->verified)
    <div class="alert alert-warning d-flex gap-3 align-items-center">
        <i class="bi bi-hourglass-split fs-3"></i>
        <div><strong>Perusahaan menunggu verifikasi admin.</strong> Anda sudah bisa membuat lowongan sebagai draf, tetapi lowongan baru bisa dibuka setelah perusahaan diverifikasi. Pastikan profil perusahaan sudah lengkap.</div>
    </div>
@endunless

<div class="row g-3 mb-4">
    @foreach ([['open', 'Lowongan aktif', 'briefcase', '#0d9488', '#ccfbf1'], ['applicants', 'Total pelamar', 'people', '#4f46e5', '#e0e7ff'], ['new', 'Pelamar baru', 'envelope-open', '#dc2626', '#fee2e2'], ['interview', 'Tahap wawancara', 'calendar-event', '#d97706', '#fef3c7'], ['accepted', 'Diterima', 'trophy', '#16a34a', '#dcfce7'], ['views', 'Total dilihat', 'eye', '#0284c7', '#e0f2fe']] as [$k, $lbl, $ic, $c, $bg])
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card h-100"><div class="card-body">
                <span class="icon mb-2" style="background: {{ $bg }}; color: {{ $c }}"><i class="bi bi-{{ $ic }}"></i></span>
                <div class="num">{{ number_format($stats[$k], 0, ',', '.') }}</div><div class="lbl">{{ $lbl }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-inbox"></i> Pelamar terbaru</span><a href="{{ route('company.applications.index') }}" class="small fw-normal">Lihat semua</a></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Pelamar</th><th>Posisi</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($latestApplications as $a)
                        <tr>
                            <td><div class="d-flex gap-2 align-items-center"><span class="avatar">{{ mb_substr($a->seeker->user->name, 0, 1) }}</span><div><div class="fw-semibold">{{ $a->seeker->user->name }}</div><div class="small text-muted">{{ $a->seeker->headline }}</div></div></div></td>
                            <td class="small">{{ $a->jobPosting->title }}</td>
                            <td class="small text-nowrap">{{ $a->applied_at->diffForHumans() }}</td>
                            <td>@include('partials.status-badge', ['status' => $a->status])</td>
                            <td class="text-end"><a href="{{ route('company.applications.show', $a) }}" class="btn btn-sm btn-light">Tinjau</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">@include('partials.empty', ['title' => 'Belum ada pelamar'])</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-funnel"></i> Funnel rekrutmen</div>
            <div class="card-body">
                @php($max = max(1, $funnel->max('total')))
                @foreach ($funnel as $key => $f)
                    <div class="d-flex align-items-center gap-2 mb-2 small">
                        <div style="width: 95px">{{ $f['label'] }}</div>
                        <div class="progress flex-grow-1" style="height: 18px"><div class="progress-bar bg-{{ \App\Models\Application::COLORS[$key] }}" style="width: {{ $f['total'] / $max * 100 }}%"></div></div>
                        <div class="fw-semibold" style="width: 28px; text-align: right">{{ $f['total'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-bar-chart"></i> Lowongan terpopuler</span><a href="{{ route('company.postings.create') }}" class="small fw-normal"><i class="bi bi-plus"></i> Buat</a></div>
            <ul class="list-group list-group-flush">
                @forelse ($topVacancies as $v)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="small"><a href="{{ route('company.postings.show', $v) }}" class="fw-semibold text-dark">{{ $v->title }}</a><div>@include('partials.vacancy-status', ['vacancy' => $v])</div></div>
                        <span class="badge bg-primary-soft rounded-pill">{{ $v->applications_count }} pelamar</span>
                    </li>
                @empty
                    <li class="list-group-item small text-muted">Belum ada lowongan. <a href="{{ route('company.postings.create') }}">Buat lowongan pertama</a></li>
                @endforelse
            </ul>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar-event"></i> Wawancara mendatang</div>
            <ul class="list-group list-group-flush">
                @forelse ($upcoming as $a)
                    <li class="list-group-item small">
                        <div class="fw-semibold">{{ $a->seeker->user->name }}</div>
                        <div class="text-muted">{{ $a->jobPosting->title }}</div>
                        <div><i class="bi bi-clock"></i> {{ tgl($a->interview_at, 'D, d M Y H:i') }}</div>
                    </li>
                @empty
                    <li class="list-group-item small text-muted">Tidak ada jadwal wawancara.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
