@php($expired = $vacancy->status === 'open' && $vacancy->deadline->endOfDay()->isPast())
@if ($expired)
    <span class="badge rounded-pill text-bg-secondary">Kedaluwarsa</span>
@else
    <span class="badge rounded-pill text-bg-{{ ['draft' => 'light border', 'open' => 'success', 'closed' => 'dark'][$vacancy->status] }}">{{ $vacancy->statusLabel() }}</span>
@endif
