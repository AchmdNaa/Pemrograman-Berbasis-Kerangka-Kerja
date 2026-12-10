@extends('layouts.panel')
@section('title', 'Pengaturan Akun')
@section('content')
<div class="row justify-content-center"><div class="col-xl-8">
<form method="POST" action="{{ route('account.update') }}" class="card" novalidate>
    @csrf @method('PUT')
    <div class="card-header"><i class="bi bi-person-gear"></i> Data akun</div>
    <div class="card-body row g-3">
        <div class="col-md-6"><label class="form-label required" for="name">Nama</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}">@include('partials.error', ['name' => 'name'])</div>
        <div class="col-md-6"><label class="form-label required" for="email">Email</label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}">@include('partials.error', ['name' => 'email'])</div>
        <div class="col-md-6"><label class="form-label" for="phone">No. HP</label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">@include('partials.error', ['name' => 'phone'])</div>
        <div class="col-md-6"><label class="form-label">Peran</label><input class="form-control" value="{{ $user->roleLabel() }}" disabled></div>
    </div>
    <div class="card-header border-top"><i class="bi bi-key"></i> Ganti password <span class="small text-muted fw-normal">(kosongkan jika tidak diganti)</span></div>
    <div class="card-body row g-3">
        <div class="col-md-4"><label class="form-label" for="current_password">Password saat ini</label><input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" autocomplete="current-password">@include('partials.error', ['name' => 'current_password'])</div>
        <div class="col-md-4"><label class="form-label" for="password">Password baru</label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">@include('partials.error', ['name' => 'password'])</div>
        <div class="col-md-4"><label class="form-label" for="password_confirmation">Ulangi password baru</label><input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>
    </div>
    <div class="card-footer bg-white text-end"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button></div>
</form>
</div></div>
@endsection
