{{-- Progres lamaran: Dikirim → Diproses → Wawancara → Hasil --}}
@php
    $reached = $application->histories->pluck('status')->all();
    $final = in_array($application->status, ['diterima', 'ditolak', 'dibatalkan']) ? $application->status : null;
    $steps = [['dikirim', 'Dikirim', 'send'], ['diproses', 'Diproses', 'hourglass-split'], ['wawancara', 'Wawancara', 'people']];
@endphp
<div class="steps">
    @foreach ($steps as [$key, $label, $icon])
        <div class="step {{ in_array($key, $reached) ? 'done' : '' }}"><div class="circle"><i class="bi bi-{{ $icon }}"></i></div>{{ $label }}</div>
    @endforeach
    <div class="step {{ $final === 'diterima' ? 'done' : ($final ? 'fail' : '') }}">
        <div class="circle"><i class="bi bi-{{ $final === 'diterima' ? 'trophy' : ($final === 'ditolak' ? 'x-lg' : ($final === 'dibatalkan' ? 'arrow-counterclockwise' : 'flag')) }}"></i></div>
        {{ $final ? \App\Models\Application::STATUSES[$final] : 'Hasil' }}
    </div>
</div>
