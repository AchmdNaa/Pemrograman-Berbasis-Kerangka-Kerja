@extends('layouts.auth')
@section('title', 'Daftar')
@section('width', '560px')
@section('content')
    @php($role = old('role', $role))
    <h1 class="h3 fw-800 mb-1">Buat akun JobConnect</h1>
    <p class="text-muted mb-4">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

    <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate data-once>
        @csrf
        <label class="form-label">Daftar sebagai</label>
        <div class="row g-2 mb-3">
            <div class="col-6">
                <input type="radio" class="btn-check" name="role" id="role-seeker" value="seeker" @checked($role === 'seeker')>
                <label class="btn btn-outline-primary w-100 py-3" for="role-seeker"><i class="bi bi-person-workspace d-block fs-3"></i>Pencari Kerja</label>
            </div>
            <div class="col-6">
                <input type="radio" class="btn-check" name="role" id="role-company" value="company" @checked($role === 'company')>
                <label class="btn btn-outline-primary w-100 py-3" for="role-company"><i class="bi bi-buildings d-block fs-3"></i>Perusahaan</label>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label required" for="name"><span data-show-when="role=seeker">Nama lengkap</span><span data-show-when="role=company">Nama penanggung jawab (HRD)</span></label>
                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required maxlength="100">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Nama wajib diisi.</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label required" for="email">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Email tidak valid.</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label required" for="phone">No. HP</label>
                <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required pattern="(\+62|0)8[0-9]{8,12}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Contoh: 081234567890.</div>@enderror
            </div>

            <div class="col-12 d-none" data-show-when="role=company">
                <div class="border rounded-3 p-3 bg-light">
                    <div class="fw-semibold mb-2"><i class="bi bi-building"></i> Data perusahaan</div>
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label required" for="company_name">Nama perusahaan</label>
                            <input class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" data-req>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="industry_id">Industri</label>
                            <select class="form-select @error('industry_id') is-invalid @enderror" id="industry_id" name="industry_id" data-req>
                                <option value="">- Pilih -</option>
                                @foreach ($industries as $id => $name)<option value="{{ $id }}" @selected((int) old('industry_id') === $id)>{{ $name }}</option>@endforeach
                            </select>
                            @error('industry_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="city_id">Kota</label>
                            <select class="form-select @error('city_id') is-invalid @enderror" id="city_id" name="city_id" data-req>
                                <option value="">- Pilih -</option>
                                @foreach ($cities as $id => $name)<option value="{{ $id }}" @selected((int) old('city_id') === $id)>{{ $name }}</option>@endforeach
                            </select>
                            @error('city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="small text-muted mt-2"><i class="bi bi-shield-check"></i> Akun perusahaan akan diverifikasi admin sebelum dapat mempublikasikan lowongan.</div>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label required" for="password">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required minlength="8" autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@else<div class="invalid-feedback">Minimal 8 karakter.</div>@enderror
                <div class="form-text">Min. 8 karakter, kombinasi huruf &amp; angka.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label required" for="password_confirmation">Ulangi password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" @checked(old('terms')) required>
                    <label class="form-check-label small" for="terms">Saya menyetujui syarat &amp; ketentuan serta kebijakan privasi JobConnect.</label>
                    @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-12"><button type="submit" class="btn btn-primary btn-lg w-100">Daftar Sekarang</button></div>
        </div>
    </form>
@endsection
