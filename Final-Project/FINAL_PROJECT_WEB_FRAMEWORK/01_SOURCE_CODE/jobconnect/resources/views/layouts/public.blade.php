<!doctype html>
<html lang="id">
<head>@include('partials.head')</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-jc sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>Job<span class="dot">Connect</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}" href="{{ route('jobs.index') }}">Cari Lowongan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" href="{{ route('companies.index') }}">Perusahaan</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 py-2 py-lg-0">
                @auth
                    @include('partials.notif-bell')
                    @include('partials.user-menu')
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    <a href="{{ route('register', ['role' => 'company']) }}" class="btn btn-link text-dark d-none d-xl-inline small">Untuk Perusahaan</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@hasSection('hero')
    @yield('hero')
@endif

<main class="flex-grow-1 py-4">
    <div class="container">
        @include('partials.alerts')
        @yield('content')
    </div>
</main>

<footer class="site-footer pt-5 pb-3 mt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center text-white fw-bold fs-5 mb-2"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>JobConnect</div>
                <p class="small mb-0">Sistem informasi lowongan kerja yang mempertemukan pencari kerja dengan perusahaan terverifikasi. Final Project Pemrograman Berbasis Kerangka Kerja — Teknik Informatika ITS.</p>
            </div>
            <div class="col-6 col-lg-2">
                <div class="text-white fw-semibold mb-2">Pencari Kerja</div>
                <ul class="list-unstyled small d-grid gap-1"><li><a href="{{ route('jobs.index') }}">Cari lowongan</a></li><li><a href="{{ route('register') }}">Buat akun</a></li><li><a href="{{ route('companies.index') }}">Daftar perusahaan</a></li></ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="text-white fw-semibold mb-2">Perusahaan</div>
                <ul class="list-unstyled small d-grid gap-1"><li><a href="{{ route('register', ['role' => 'company']) }}">Pasang lowongan</a></li><li><a href="{{ route('login') }}">Masuk dashboard</a></li></ul>
            </div>
            <div class="col-lg-3 small">
                <div class="text-white fw-semibold mb-2">Kontak</div>
                <div><i class="bi bi-geo-alt"></i> Kampus ITS Sukolilo, Surabaya</div>
                <div><i class="bi bi-envelope"></i> halo@jobconnect.test</div>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="small text-center">&copy; {{ date('Y') }} JobConnect · Dibangun dengan Laravel {{ app()->version() }} &amp; Bootstrap 5</div>
        <div class="small text-center mt-1 opacity-75">This service uses the ESCO classification of the European Commission. Data teknologi dari O*NET 31.0 (U.S. Department of Labor/ETA, CC BY 4.0).</div>
    </div>
</footer>
<script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('vendor-scripts')
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
