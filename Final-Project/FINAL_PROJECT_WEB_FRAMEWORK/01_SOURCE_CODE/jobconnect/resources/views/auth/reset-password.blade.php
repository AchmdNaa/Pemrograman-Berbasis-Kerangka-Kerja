@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
    <h1 class="h3 fw-800 mb-1">Buat password baru</h1>
    <p class="text-muted mb-4">Password minimal 8 karakter, kombinasi huruf dan angka.</p>
    <form method="POST" action="{{ route('password.update') }}" class="needs-validation" novalidate data-once>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password baru</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required minlength="8" autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Ulangi password baru</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn btn-primary btn-lg w-100">Simpan password</button>
    </form>
@endsection
