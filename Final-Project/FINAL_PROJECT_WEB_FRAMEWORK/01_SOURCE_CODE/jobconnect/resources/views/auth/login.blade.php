@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
    <h1 class="h3 fw-800 mb-1">Masuk ke akun Anda</h1>
    <p class="text-muted mb-4">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>

    <form method="POST" action="{{ url('/login') }}" class="needs-validation" novalidate data-once>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Masukkan email yang valid.</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Password wajib diisi.</div>@enderror
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
            <a href="{{ route('password.request') }}" class="small">Lupa password?</a>
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
    </form>

    <div class="card bg-light shadow-none mt-4">
        <div class="card-body small">
            <div class="fw-semibold mb-1"><i class="bi bi-info-circle"></i> Akun demo (password: <code>Password123</code>)</div>
            <div class="d-grid gap-1">
                <div>Admin: <code>admin@jobconnect.test</code></div>
                <div>Perusahaan: <code>hr@nusantaradigital.test</code></div>
                <div>Pencari kerja: <code>najwa@mail.test</code></div>
            </div>
        </div>
    </div>
@endsection
