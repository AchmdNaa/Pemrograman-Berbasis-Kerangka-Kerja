<div class="text-center py-5 text-muted">
    <i class="bi bi-{{ $icon ?? 'inbox' }} display-5 d-block mb-2 opacity-50"></i>
    <div class="fw-semibold">{{ $title ?? 'Belum ada data' }}</div>
    @isset($text)<div class="small">{{ $text }}</div>@endisset
    {{ $slot ?? '' }}
</div>
