@extends('layouts.panel')
@section('title', 'Detail Lamaran')
@section('subtitle', $application->code . ' · ' . $application->jobPosting->title . ' — ' . $application->jobPosting->company->name)
@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4"><div class="card-body p-4">@include('partials.steps')</div></div>
        @include('partials.applicant-profile')
    </div>
    <div class="col-xl-4">
        <div class="card mb-4"><div class="card-body small">
            <div class="mb-2">Status: @include('partials.status-badge', ['status' => $application->status])</div>
            <div class="text-muted"><i class="bi bi-info-circle"></i> Admin hanya dapat memantau. Perubahan status dilakukan oleh perusahaan pemilik lowongan.</div>
        </div></div>
        <div class="card"><div class="card-header"><i class="bi bi-clock-history"></i> Riwayat status</div><div class="card-body">@include('partials.timeline', ['histories' => $application->histories])</div></div>
    </div>
</div>
@endsection
