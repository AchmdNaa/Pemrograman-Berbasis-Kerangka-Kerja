@php($icons = ['dikirim' => 'send', 'diproses' => 'hourglass-split', 'wawancara' => 'people', 'diterima' => 'check-lg', 'ditolak' => 'x-lg', 'dibatalkan' => 'arrow-counterclockwise'])
@php($bg = ['dikirim' => '#64748b', 'diproses' => '#0ea5e9', 'wawancara' => '#f59e0b', 'diterima' => '#16a34a', 'ditolak' => '#dc2626', 'dibatalkan' => '#334155'])
<ul class="timeline">
    @foreach ($histories as $h)
        <li>
            <span class="dot" style="background: {{ $bg[$h->status] ?? '#64748b' }}"><i class="bi bi-{{ $icons[$h->status] ?? 'circle' }}"></i></span>
            <div class="d-flex justify-content-between flex-wrap gap-1">
                <strong>{{ $h->statusLabel() }}</strong>
                <span class="small text-muted">{{ tgl($h->created_at, 'd M Y, H:i') }}</span>
            </div>
            @if ($h->note)<div class="small text-secondary mt-1">{{ $h->note }}</div>@endif
            @if ($h->changer)<div class="text-muted" style="font-size:.75rem">oleh {{ $h->changer->name }}</div>@endif
        </li>
    @endforeach
</ul>
