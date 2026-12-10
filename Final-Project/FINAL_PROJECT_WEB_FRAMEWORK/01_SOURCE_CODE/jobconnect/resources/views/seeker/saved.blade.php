@extends('layouts.panel')
@section('title', 'Lowongan Tersimpan')
@section('content')
<div class="card">
    <div class="list-group list-group-flush">
        @forelse ($vacancies as $v)
            <div class="list-group-item p-3 d-flex flex-wrap gap-3 align-items-center">
                @include('partials.company-logo', ['company' => $v->company])
                <div class="flex-grow-1 min-w-0">
                    <a href="{{ route('jobs.show', $v) }}" class="fw-semibold text-dark">{{ $v->title }}</a>
                    <div class="small text-muted">{{ $v->company->name }} · {{ $v->city->name }} · {{ $v->typeLabel() }}</div>
                    <div class="small">{{ $v->salaryRange() }} · <span class="{{ $v->isAcceptingApplications() ? 'text-success' : 'text-danger' }}">{{ $v->isAcceptingApplications() ? 'Ditutup ' . $v->deadline->endOfDay()->diffForHumans() : 'Sudah ditutup' }}</span></div>
                </div>
                <div class="d-flex gap-2">
                    @if (in_array($v->id, $appliedIds))
                        <span class="badge text-bg-success align-self-center">Sudah melamar</span>
                    @elseif ($v->isAcceptingApplications())
                        <a href="{{ route('seeker.applications.create', $v) }}" class="btn btn-sm btn-primary">Lamar</a>
                    @endif
                    <form method="POST" action="{{ route('seeker.saved.toggle', $v) }}">@csrf<button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-bookmark-x"></i></button></form>
                </div>
            </div>
        @empty
            @include('partials.empty', ['icon' => 'bookmark', 'title' => 'Belum ada lowongan tersimpan', 'text' => 'Klik ikon simpan pada lowongan untuk menyimpannya di sini.'])
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $vacancies->links() }}</div>
@endsection
