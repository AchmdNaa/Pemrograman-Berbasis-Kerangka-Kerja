@php($p = $application->seeker)
@php($postingSkills = $application->jobPosting->skills)
@php($mine = $p->skills->pluck('pivot.level', 'id')->all())
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex gap-3 align-items-center mb-3">
            <span class="avatar" style="width:60px;height:60px;font-size:1.4rem">{{ mb_substr($p->user->name, 0, 1) }}</span>
            <div>
                <div class="h5 fw-bold mb-0">{{ $p->user->name }}</div>
                <div class="text-muted">{{ $p->headline }}</div>
                <span class="badge bg-primary-soft">{{ $p->typeLabel() }}</span>
            </div>
        </div>
        <div class="row g-2 small">
            <div class="col-md-6"><i class="bi bi-envelope text-primary"></i> {{ $p->user->email }}</div>
            <div class="col-md-6"><i class="bi bi-telephone text-primary"></i> {{ $p->user->phone ?? '-' }}</div>
            <div class="col-md-6"><i class="bi bi-geo-alt text-primary"></i> {{ $p->city?->name ?? '-' }}</div>
            <div class="col-md-6"><i class="bi bi-mortarboard text-primary"></i> {{ $p->education?->name ?? '-' }} {{ $p->graduation_year ? "({$p->graduation_year})" : '' }} {{ $p->gpa ? '· IPK ' . number_format($p->gpa, 2) : '' }}</div>
            <div class="col-md-6"><i class="bi bi-briefcase text-primary"></i> Pengalaman {{ $p->years_experience }} tahun</div>
            <div class="col-md-6"><i class="bi bi-cash text-primary"></i> Ekspektasi gaji {{ $p->expected_salary ? rupiah($p->expected_salary) : '-' }}</div>
        </div>
        @if ($p->summary)<p class="small text-secondary mt-3 mb-0">{{ $p->summary }}</p>@endif
    </div>
</div>
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-lightning"></i> Kecocokan skill dengan lowongan</div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach ($postingSkills as $skill)@include('partials.skill-chip', ['mySkills' => $mine ?: [0 => 0]])@endforeach
        </div>
        <div class="small text-muted mb-1">Semua skill pelamar:</div>
        <div class="d-flex flex-wrap gap-2">
            @forelse ($p->skills as $s)<span class="chip">{{ $s->name }} @include('partials.skill-level', ['level' => $s->pivot->level])</span>@empty<span class="small text-muted">Belum mengisi skill.</span>@endforelse
        </div>
    </div>
</div>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center"><span><i class="bi bi-envelope-paper"></i> Surat lamaran</span><span class="small text-muted fw-normal">{{ tgl($application->applied_at, 'd M Y H:i') }}</span></div>
    <div class="card-body job-body small">{{ $application->cover_letter ?: '-' }}</div>
    <div class="card-footer bg-white">
        <a href="{{ route('cv.application', $application) }}" target="_blank" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Buka CV ({{ $application->cv_original_name ?? 'PDF' }})</a>
    </div>
</div>
