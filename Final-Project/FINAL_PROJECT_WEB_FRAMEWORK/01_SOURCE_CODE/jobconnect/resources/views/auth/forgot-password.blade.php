@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('content')
    <h1 class="h3 fw-800 mb-1">Lupa password</h1>
    <p class="text-muted mb-4">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>
    @if (session('dev_reset_link'))
        <div class="alert alert-info small"><i class="bi bi-tools"></i> <strong>Mode pengembangan</strong> (email dicatat ke log):<br>
            <a href="{{ session('dev_reset_link') }}" class="text-break">{{ session('dev_reset_link') }}</a></div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate data-once>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Masukkan email yang valid.</div>@enderror
        </div>
        <button class="btn btn-primary btn-lg w-100">Kirim tautan reset</button>
    </form>
    <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Kembali ke login</a></p>
@endsection
