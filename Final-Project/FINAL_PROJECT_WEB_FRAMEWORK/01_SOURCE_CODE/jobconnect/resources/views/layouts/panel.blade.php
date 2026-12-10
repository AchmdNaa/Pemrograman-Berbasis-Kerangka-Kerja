<!doctype html>
<html lang="id">
<head>@include('partials.head')</head>
<body>
@php($u = auth()->user())
<div class="panel-wrap">
    <aside class="sidebar">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>JobConnect</a>
        <div class="px-3 pb-2">
            <div class="rounded-3 p-2 small" style="background: rgba(255,255,255,.05)">
                <div class="text-white fw-semibold text-truncate">{{ $u->isCompany() ? $u->company->name : $u->name }}</div>
                <div class="text-secondary" style="font-size:.75rem">{{ $u->roleLabel() }}
                    @if ($u->isCompany())
                        · @if ($u->company->verified)<span class="text-info"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>@else<span class="text-warning"><i class="bi bi-hourglass-split"></i> Menunggu verifikasi</span>@endif
                    @endif
                </div>
            </div>
        </div>
        <nav class="nav flex-column pb-4">
            @php($is = fn (...$r) => request()->routeIs(...$r) ? 'active' : '')
            @if ($u->isAdmin())
                <div class="heading">Utama</div>
                <a class="nav-link {{ $is('admin.dashboard') }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link {{ $is('admin.users.*') }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Pengguna</a>
                @php($pending = \App\Models\Company::where('verified', false)->count())
                <a class="nav-link {{ $is('admin.companies.*') }}" href="{{ route('admin.companies.index') }}"><i class="bi bi-buildings"></i> Perusahaan @if($pending)<span class="badge bg-warning text-dark">{{ $pending }}</span>@endif</a>
                <div class="heading">Data Master</div>
                @foreach (\App\Support\MasterData::all() as $key => $m)
                    <a class="nav-link {{ request()->routeIs('admin.master.*') && request()->route('resource') === $key ? 'active' : '' }}" href="{{ route('admin.master.index', $key) }}"><i class="bi bi-{{ $m['icon'] }}"></i> {{ $m['label'] }}</a>
                @endforeach
                <div class="heading">Transaksi</div>
                <a class="nav-link {{ $is('admin.postings.*') }}" href="{{ route('admin.postings.index') }}"><i class="bi bi-briefcase"></i> Lowongan</a>
                <a class="nav-link {{ $is('admin.applications.*') }}" href="{{ route('admin.applications.index') }}"><i class="bi bi-file-earmark-person"></i> Lamaran</a>
                <a class="nav-link {{ $is('admin.reports.*') }}" href="{{ route('admin.reports.index') }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
                <div class="heading">Analitik Graph <span class="badge bg-info-subtle text-info-emphasis ms-1" style="font-size:.6rem">Neo4j</span></div>
                <a class="nav-link {{ $is('admin.market') }}" href="{{ route('admin.market') }}"><i class="bi bi-graph-up-arrow"></i> Pasar Kerja</a>
                <a class="nav-link {{ $is('admin.explorer') }}" href="{{ route('admin.explorer') }}"><i class="bi bi-diagram-3"></i> Graph Explorer</a>
            @elseif ($u->isCompany())
                <div class="heading">Utama</div>
                <a class="nav-link {{ $is('company.dashboard') }}" href="{{ route('company.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link {{ $is('company.profile.*') }}" href="{{ route('company.profile.edit') }}"><i class="bi bi-building"></i> Profil Perusahaan</a>
                <div class="heading">Rekrutmen</div>
                <a class="nav-link {{ $is('company.postings.*') }}" href="{{ route('company.postings.index') }}"><i class="bi bi-briefcase"></i> Kelola Lowongan</a>
                @php($newApps = \App\Models\Application::where('status', 'dikirim')->whereHas('jobPosting', fn ($q) => $q->where('company_id', $u->company->id))->count())
                <a class="nav-link {{ $is('company.applications.*') }}" href="{{ route('company.applications.index') }}"><i class="bi bi-people"></i> Kelola Pelamar @if($newApps)<span class="badge bg-danger">{{ $newApps }}</span>@endif</a>
                <a class="nav-link {{ $is('company.reports.*') }}" href="{{ route('company.reports.index') }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
            @else
                <div class="heading">Utama</div>
                <a class="nav-link {{ $is('seeker.dashboard') }}" href="{{ route('seeker.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="nav-link {{ $is('seeker.profile.*') }}" href="{{ route('seeker.profile.edit') }}"><i class="bi bi-person-badge"></i> Profil &amp; Skill</a>
                <div class="heading">Lowongan</div>
                <a class="nav-link {{ $is('jobs.*') }}" href="{{ route('jobs.index') }}"><i class="bi bi-search"></i> Cari Lowongan</a>
                <a class="nav-link {{ $is('seeker.applications.*') }}" href="{{ route('seeker.applications.index') }}"><i class="bi bi-send"></i> Lamaran Saya</a>
                <a class="nav-link {{ $is('seeker.saved.*') }}" href="{{ route('seeker.saved.index') }}"><i class="bi bi-bookmark"></i> Tersimpan</a>
                <div class="heading">Karier <span class="badge bg-info-subtle text-info-emphasis ms-1" style="font-size:.6rem">Neo4j</span></div>
                <a class="nav-link {{ $is('seeker.recommendations') }}" href="{{ route('seeker.recommendations') }}"><i class="bi bi-stars"></i> Rekomendasi</a>
                <a class="nav-link {{ $is('seeker.skill-gap') }}" href="{{ route('seeker.skill-gap') }}"><i class="bi bi-bar-chart-steps"></i> Skill Gap &amp; Kursus</a>
                <a class="nav-link {{ $is('seeker.career-path') }}" href="{{ route('seeker.career-path') }}"><i class="bi bi-signpost-split"></i> Jalur Karier</a>
                <a class="nav-link {{ $is('seeker.similar-jobs') }}" href="{{ route('seeker.similar-jobs') }}"><i class="bi bi-intersect"></i> Pekerjaan Mirip</a>
            @endif
            <div class="heading">Akun</div>
            <a class="nav-link {{ $is('notifications.*') }}" href="{{ route('notifications.index') }}"><i class="bi bi-bell"></i> Notifikasi</a>
            <a class="nav-link {{ $is('account.*') }}" href="{{ route('account.edit') }}"><i class="bi bi-gear"></i> Pengaturan Akun</a>
        </nav>
    </aside>
    <div class="sidebar-backdrop"></div>

    <div class="flex-grow-1" style="min-width: 0">
        <header class="topbar px-3 px-lg-4 py-2 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none" data-toggle-sidebar aria-label="Menu"><i class="bi bi-list"></i></button>
                <div>
                    <h1 class="h5 fw-bold mb-0">@yield('title')</h1>
                    @hasSection('subtitle')<div class="small text-muted d-none d-md-block">@yield('subtitle')</div>@endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @include('partials.notif-bell')
                @include('partials.user-menu')
            </div>
        </header>
        <main class="p-3 p-lg-4">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('vendor-scripts')
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
