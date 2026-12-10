@extends('layouts.panel')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="row justify-content-center"><div class="col-xl-7">
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card" novalidate>
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <div class="col-md-6"><label class="form-label required" for="name">Nama</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}">@include('partials.error', ['name' => 'name'])</div>
        <div class="col-md-6"><label class="form-label required" for="email">Email</label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}">@include('partials.error', ['name' => 'email'])</div>
        <div class="col-md-6"><label class="form-label" for="phone">No. HP</label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">@include('partials.error', ['name' => 'phone'])</div>
        <div class="col-md-6"><label class="form-label {{ $user->exists ? '' : 'required' }}" for="role">Peran</label>
            @if ($user->exists)
                <input class="form-control" value="{{ $user->roleLabel() }}" disabled><div class="form-text">Peran tidak dapat diubah.</div>
            @else
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role">@foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>@endforeach</select>@include('partials.error', ['name' => 'role'])
            @endif
        </div>
        @unless ($user->exists)
            <div class="col-12 d-none" data-show-when="role=company"><label class="form-label required" for="company_name">Nama perusahaan</label><input class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}">@include('partials.error', ['name' => 'company_name'])</div>
        @endunless
        <div class="col-md-6"><label class="form-label {{ $user->exists ? '' : 'required' }}" for="password">Password {{ $user->exists ? 'baru' : '' }}</label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">@include('partials.error', ['name' => 'password'])@if($user->exists)<div class="form-text">Kosongkan jika tidak diganti.</div>@endif</div>
        <div class="col-md-6"><label class="form-label" for="password_confirmation">Ulangi password</label><input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>
        <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $user->is_active))><label class="form-check-label" for="is_active">Akun aktif (dapat login)</label></div></div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between"><a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button></div>
</form>
</div></div>
@endsection
