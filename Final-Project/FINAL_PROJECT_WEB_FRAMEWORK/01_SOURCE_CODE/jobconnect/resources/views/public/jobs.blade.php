@extends('layouts.public')
@section('title', 'Cari Lowongan')
@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <form method="GET" action="{{ route('jobs.index') }}" class="card filter position-sticky" style="top: 80px">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-funnel"></i> Filter</span><a href="{{ route('jobs.index') }}" class="small fw-normal">Reset</a></div>
            <div class="card-body d-grid gap-3">
                <div><label class="form-label small fw-semibold" for="q">Kata kunci</label><input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Posisi, perusahaan, skill"></div>
                <div>
                    <label class="form-label small fw-semibold" for="city">Kota</label>
                    <select class="form-select" id="city" name="city"><option value="">Semua kota</option>
                        @foreach ($cities as $id => $name)<option value="{{ $id }}" @selected((int) ($filters['city'] ?? 0) === $id)>{{ $name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold" for="category">Kategori pekerjaan</label>
                    <select class="form-select" id="category" name="category"><option value="">Semua kategori</option>
                        @foreach ($categories as $c)<option value="{{ $c->slug }}" @selected(($filters['category'] ?? '') === $c->slug)>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold" for="type">Tipe kerja</label>
                    <select class="form-select" id="type" name="type"><option value="">Semua tipe</option>
                        @foreach (\App\Models\JobPosting::TYPES as $k => $v)<option value="{{ $k }}" @selected(($filters['type'] ?? '') === $k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <div class="form-label small fw-semibold">Sistem kerja</div>
                    @foreach (['' => 'Semua'] + \App\Models\JobPosting::MODES as $k => $v)
                        <div class="form-check"><input class="form-check-input" type="radio" name="mode" id="mode-{{ $k ?: 'all' }}" value="{{ $k }}" @checked(($filters['mode'] ?? '') === $k)><label class="form-check-label small" for="mode-{{ $k ?: 'all' }}">{{ $v }}</label></div>
                    @endforeach
                </div>
                <div>
                    <label class="form-label small fw-semibold" for="salary">Gaji minimal (Rp)</label>
                    <input class="form-control @error('salary') is-invalid @enderror" id="salary" name="salary" value="{{ $filters['salary'] ?? '' }}" inputmode="numeric" data-rupiah placeholder="mis. 6.000.000">
                    @include('partials.error', ['name' => 'salary'])
                </div>
                <button class="btn btn-primary"><i class="bi bi-search"></i> Terapkan</button>
            </div>
        </form>
    </div>
    <div class="col-lg-9">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h4 fw-800 mb-0">Lowongan Kerja</h1>
                <div class="small text-muted">Menampilkan {{ $vacancies->total() }} lowongan @if(!empty($filters['q'])) untuk "<strong>{{ $filters['q'] }}</strong>"@endif</div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @if (auth()->user()?->isSeeker())<a href="{{ route('seeker.recommendations') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-stars"></i> Urutkan menurut kecocokan</a>@endif
                <form method="GET" class="d-flex align-items-center gap-2">
                    @foreach (collect($filters)->except('sort')->filter() as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                    <label for="sort" class="small text-muted text-nowrap">Urutkan</label>
                    <select id="sort" name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="latest" @selected(($filters['sort'] ?? '') === 'latest')>Terbaru</option>
                        <option value="salary" @selected(($filters['sort'] ?? '') === 'salary')>Gaji tertinggi</option>
                        <option value="deadline" @selected(($filters['sort'] ?? '') === 'deadline')>Segera ditutup</option>
                    </select>
                </form>
            </div>
        </div>
        <div class="row g-3">
            @forelse ($vacancies as $vacancy)
                <div class="col-md-6 col-xl-4 position-relative">
                    @include('partials.job-card')
                    @if (auth()->user()?->isSeeker())
                        <form method="POST" action="{{ route('seeker.saved.toggle', $vacancy) }}" class="position-absolute" style="top: 10px; right: 20px; z-index: 2">
                            @csrf
                            <button class="btn btn-sm btn-light rounded-circle" title="{{ in_array($vacancy->id, $savedIds) ? 'Hapus dari simpanan' : 'Simpan lowongan' }}"><i class="bi {{ in_array($vacancy->id, $savedIds) ? 'bi-bookmark-fill text-primary' : 'bi-bookmark' }}"></i></button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="col-12"><div class="card">@include('partials.empty', ['icon' => 'search', 'title' => 'Lowongan tidak ditemukan', 'text' => 'Coba ubah kata kunci atau filter pencarian.'])</div></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $vacancies->links() }}</div>
    </div>
</div>
@endsection
