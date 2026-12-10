<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · JobConnect</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="container text-center" style="max-width: 520px">
    <i class="bi bi-@yield('icon') display-1 text-primary"></i>
    <div class="display-3 fw-800 mt-2">@yield('code')</div>
    <h1 class="h4 fw-bold">@yield('heading')</h1>
    <p class="text-muted">@yield('text')</p>
    <div class="d-flex gap-2 justify-content-center">
        <a href="{{ url()->previous() }}" class="btn btn-light">Kembali</a>
        <a href="{{ url('/') }}" class="btn btn-primary">Ke Beranda</a>
    </div>
</div>
</body>
</html>
