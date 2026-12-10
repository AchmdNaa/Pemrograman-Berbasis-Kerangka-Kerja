<div class="card job-card">
    <div class="card-body d-flex flex-column">
        <div class="d-flex gap-3 mb-3 min-w-0">
            @include('partials.company-logo', ['company' => $vacancy->company])
            <div class="min-w-0">
                <a href="{{ route('jobs.show', $vacancy) }}" class="title stretched-link d-block text-truncate">{{ $vacancy->title }}</a>
                <div class="small text-muted text-truncate">{{ $vacancy->company->name }} @if($vacancy->company->verified)<i class="bi bi-patch-check-fill text-primary" title="Terverifikasi"></i>@endif</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-1 mb-3">
            <span class="chip"><i class="bi bi-geo-alt"></i> {{ $vacancy->city?->name }}</span>
            <span class="chip teal">{{ $vacancy->typeLabel() }}</span>
            <span class="chip">{{ $vacancy->modeLabel() }}</span>
        </div>
        <div class="fw-semibold small mb-2"><i class="bi bi-cash-stack text-primary"></i> {{ $vacancy->salaryRange() }}</div>
        <div class="mt-auto d-flex justify-content-between small text-muted pt-2 border-top">
            <span><i class="bi bi-clock"></i> {{ ($vacancy->posted_at ?? $vacancy->created_at)->diffForHumans() }}</span>
            <span><i class="bi bi-calendar-x"></i> s.d. {{ tgl($vacancy->deadline) }}</span>
        </div>
    </div>
</div>
