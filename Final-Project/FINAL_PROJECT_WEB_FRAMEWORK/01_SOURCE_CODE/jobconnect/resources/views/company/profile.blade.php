@extends('layouts.panel')
@section('title', 'Profil Perusahaan')
@section('content')
<form method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data" novalidate>
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-building"></i> Informasi perusahaan</div>
                <div class="card-body row g-3">
                    <div class="col-md-8"><label class="form-label required" for="name">Nama perusahaan</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $company->name) }}">@include('partials.error', ['name' => 'name'])</div>
                    <div class="col-md-4"><label class="form-label required" for="size">Skala</label>
                        <select class="form-select @error('size') is-invalid @enderror" id="size" name="size">@foreach (\App\Models\Company::SIZES as $k => $v)<option value="{{ $k }}" @selected(old('size', $company->size) === $k)>{{ $v }}</option>@endforeach</select>@include('partials.error', ['name' => 'size'])</div>
                    <div class="col-md-4"><label class="form-label required" for="industry_id">Industri</label>
                        <select class="form-select @error('industry_id') is-invalid @enderror" id="industry_id" name="industry_id"><option value="">- Pilih -</option>@foreach ($industries as $id => $n)<option value="{{ $id }}" @selected((int) old('industry_id', $company->industry_id) === $id)>{{ $n }}</option>@endforeach</select>@include('partials.error', ['name' => 'industry_id'])</div>
                    <div class="col-md-4"><label class="form-label required" for="city_id">Kota</label>
                        <select class="form-select @error('city_id') is-invalid @enderror" id="city_id" name="city_id"><option value="">- Pilih -</option>@foreach ($cities as $id => $n)<option value="{{ $id }}" @selected((int) old('city_id', $company->city_id) === $id)>{{ $n }}</option>@endforeach</select>@include('partials.error', ['name' => 'city_id'])</div>
                    <div class="col-md-4"><label class="form-label" for="employee_range">Jumlah karyawan</label>
                        <select class="form-select @error('employee_range') is-invalid @enderror" id="employee_range" name="employee_range"><option value="">- Pilih -</option>@foreach (['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+'] as $s)<option @selected(old('employee_range', $company->employee_range) === $s)>{{ $s }}</option>@endforeach</select>@include('partials.error', ['name' => 'employee_range'])</div>
                    <div class="col-md-4"><label class="form-label" for="founded_year">Tahun berdiri</label><input type="number" class="form-control @error('founded_year') is-invalid @enderror" id="founded_year" name="founded_year" value="{{ old('founded_year', $company->founded_year) }}">@include('partials.error', ['name' => 'founded_year'])</div>
                    <div class="col-md-6"><label class="form-label" for="address">Alamat</label><input class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $company->address) }}">@include('partials.error', ['name' => 'address'])</div>
                    <div class="col-md-6"><label class="form-label" for="website">Website</label><input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $company->website) }}" placeholder="https://">@include('partials.error', ['name' => 'website'])</div>
                    <div class="col-12"><label class="form-label" for="description">Deskripsi perusahaan</label><textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6" data-count="3000">{{ old('description', $company->description) }}</textarea>@include('partials.error', ['name' => 'description'])</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-image"></i> Logo</div>
                <div class="card-body text-center">
                    <div id="logo-preview" class="logo-box lg mb-3">@if ($company->logo)<img src="{{ $company->logoUrl() }}" alt="Logo">@else{{ $company->initials() }}@endif</div>
                    <input type="file" class="form-control @error('logo') is-invalid @enderror" name="logo" accept="image/png,image/jpeg,image/webp" data-preview="#logo-preview" aria-label="Logo">
                    @include('partials.error', ['name' => 'logo'])
                    <div class="form-text">JPG/PNG/WEBP, maks. 1 MB.</div>
                    @if ($company->logo)<div class="form-check text-start mt-2"><input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo"><label class="form-check-label small" for="remove_logo">Hapus logo</label></div>@endif
                </div>
            </div>
            <div class="card">
                <div class="card-body small">
                    <div class="mb-2">Status: @if ($company->verified)<span class="badge text-bg-success"><i class="bi bi-patch-check"></i> Terverifikasi</span> <span class="text-muted">sejak {{ tgl($company->verified_at) }}</span>@else<span class="badge text-bg-warning">Menunggu verifikasi</span>@endif</div>
                    @if ($company->verified)<a href="{{ route('companies.show', $company) }}" target="_blank" class="d-block mb-3"><i class="bi bi-box-arrow-up-right"></i> Lihat halaman publik</a>@endif
                    <button class="btn btn-primary w-100"><i class="bi bi-save"></i> Simpan Profil</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
