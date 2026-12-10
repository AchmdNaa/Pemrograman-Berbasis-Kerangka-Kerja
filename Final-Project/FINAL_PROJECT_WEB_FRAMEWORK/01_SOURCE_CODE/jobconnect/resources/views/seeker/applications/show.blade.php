@extends('layouts.panel')
@section('title', 'Detail Lamaran')
@section('subtitle', $application->code)
@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                    @include('partials.company-logo', ['company' => $application->jobPosting->company])
                    <div class="flex-grow-1">
                        <a href="{{ route('jobs.show', $application->jobPosting) }}" class="h5 fw-bold text-dark mb-0 d-block">{{ $application->jobPosting->title }}</a>
                        <div class="text-muted small">{{ $application->jobPosting->company->name }} · {{ $application->jobPosting->city->name }}</div>
                    </div>
                    <div class="fs-6">@include('partials.status-badge', ['status' => $application->status])</div>
                </div>
                @include('partials.steps')
            </div>
        </div>

        @if ($application->status === 'wawancara' && $application->interview_at)
            <div class="alert alert-warning d-flex gap-3 align-items-center">
                <i class="bi bi-calendar-event fs-2"></i>
                <div><div class="fw-bold">Undangan wawancara</div>
                    <div>{{ $application->interview_at->translatedFormat('l, d F Y · H:i') }} WIB</div>
                    <div><i class="bi bi-geo-alt"></i> {{ $application->interview_location }}</div></div>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-envelope-paper"></i> Surat lamaran</div>
            <div class="card-body job-body small">{{ $application->cover_letter }}</div>
            <div class="card-footer bg-white small"><i class="bi bi-paperclip"></i> Lampiran: <a href="{{ route('cv.application', $application) }}" target="_blank">{{ $application->cv_original_name ?? 'CV.pdf' }}</a></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-clock-history"></i> Riwayat status</div>
            <div class="card-body">@include('partials.timeline', ['histories' => $application->histories])</div>
        </div>
        @can('withdraw', $application)
            @if ($application->canWithdraw())
                <form method="POST" action="{{ route('seeker.applications.withdraw', $application) }}" data-confirm="Batalkan lamaran ini? Tindakan ini tidak dapat diurungkan.">
                    @csrf
                    <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle"></i> Batalkan Lamaran</button>
                </form>
            @endif
        @endcan
    </div>
</div>
@endsection
