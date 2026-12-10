@extends('layouts.panel')
@section('title', 'Tinjau Lamaran')
@section('subtitle', $application->code . ' · ' . $application->jobPosting->title)
@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card mb-4"><div class="card-body p-4">@include('partials.steps')</div></div>
        @include('partials.applicant-profile')
    </div>
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-arrow-repeat"></i> Ubah status</div>
            <div class="card-body">
                <div class="mb-3">Status saat ini: @include('partials.status-badge', ['status' => $application->status])</div>
                @if ($application->interview_at && $application->status === 'wawancara')
                    <div class="alert alert-warning small py-2"><i class="bi bi-calendar-event"></i> {{ tgl($application->interview_at, 'd M Y H:i') }} WIB<br><i class="bi bi-geo-alt"></i> {{ $application->interview_location }}</div>
                @endif
                @if ($next = $application->nextStatuses())
                    <form method="POST" action="{{ route('company.applications.status', $application) }}" novalidate data-once>
                        @csrf @method('PATCH')
                        <label class="form-label required" for="status">Status baru</label>
                        <select class="form-select mb-2 @error('status') is-invalid @enderror" id="status" name="status">
                            @foreach ($next as $s)<option value="{{ $s }}" @selected(old('status') === $s)>{{ \App\Models\Application::STATUSES[$s] }}</option>@endforeach
                        </select>
                        @include('partials.error', ['name' => 'status'])
                        <div class="d-none" data-show-when="status=wawancara">
                            <label class="form-label required" for="interview_at">Jadwal wawancara</label>
                            <input type="datetime-local" class="form-control mb-2 @error('interview_at') is-invalid @enderror" id="interview_at" name="interview_at" value="{{ old('interview_at') }}">
                            @include('partials.error', ['name' => 'interview_at'])
                            <label class="form-label required" for="interview_location">Lokasi / link meeting</label>
                            <input class="form-control mb-2 @error('interview_location') is-invalid @enderror" id="interview_location" name="interview_location" value="{{ old('interview_location') }}" placeholder="Kantor pusat atau link Google Meet">
                            @include('partials.error', ['name' => 'interview_location'])
                        </div>
                        <label class="form-label" for="note">Catatan untuk pelamar</label>
                        <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" maxlength="1000" placeholder="Wajib diisi jika menolak">{{ old('note') }}</textarea>
                        @include('partials.error', ['name' => 'note'])
                        <button type="submit" class="btn btn-primary w-100 mt-3"><i class="bi bi-check2"></i> Simpan &amp; Kirim Notifikasi</button>
                    </form>
                @else
                    <div class="small text-muted"><i class="bi bi-lock"></i> Status sudah final dan tidak dapat diubah lagi.</div>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history"></i> Riwayat status</div>
            <div class="card-body">@include('partials.timeline', ['histories' => $application->histories])</div>
        </div>
    </div>
</div>
@endsection
