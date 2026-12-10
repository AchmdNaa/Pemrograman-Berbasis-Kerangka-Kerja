<!doctype html>
<html lang="id">
<head>@include('partials.head')</head>
<body>
<div class="container-fluid">
    <div class="row min-vh-100">
        <div class="col-lg-5 d-none d-lg-flex hero flex-column justify-content-between p-5">
            <a href="{{ route('home') }}" class="text-white fw-bold fs-4 d-flex align-items-center"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>JobConnect</a>
            <div>
                <h2 class="fw-800 display-6 mb-3">Temukan pekerjaan impian, atau talenta terbaik untuk tim Anda.</h2>
                <ul class="list-unstyled opacity-75 d-grid gap-2">
                    <li><i class="bi bi-check-circle-fill text-info me-2"></i>Lowongan dari perusahaan terverifikasi</li>
                    <li><i class="bi bi-check-circle-fill text-info me-2"></i>Lamar dengan sekali klik menggunakan CV di profil</li>
                    <li><i class="bi bi-check-circle-fill text-info me-2"></i>Pantau status lamaran secara real-time</li>
                </ul>
            </div>
            <div class="small opacity-50">&copy; {{ date('Y') }} JobConnect</div>
        </div>
        <div class="col-lg-7 d-flex align-items-center justify-content-center py-5 bg-white">
            <div class="w-100 px-3" style="max-width: @yield('width', '440px')">
                <a href="{{ route('home') }}" class="d-lg-none fw-bold fs-4 d-flex align-items-center mb-4 text-dark"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>JobConnect</a>
                @include('partials.alerts', ['hideErrorSummary' => true])
                @yield('content')
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
