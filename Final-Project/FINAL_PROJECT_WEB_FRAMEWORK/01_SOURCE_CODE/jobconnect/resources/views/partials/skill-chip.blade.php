{{-- Chip skill lowongan: hijau bila pelamar memenuhi level, merah bila kurang --}}
@php($have = $mySkills[$skill->id] ?? null)
@php($ok = $have !== null && $have >= $skill->pivot->min_level)
<span class="skill-chip {{ isset($mySkills) && $mySkills !== [] ? ($ok ? 'ok' : 'miss') : '' }} {{ $skill->pivot->is_required ? 'req' : '' }}"
      title="{{ $skill->pivot->is_required ? 'Wajib' : 'Opsional' }} · level minimum {{ $skill->pivot->min_level }}{{ $have !== null ? ' · level Anda ' . $have : '' }}{{ $skill->esco_match === 'exact' ? ' · konsep ESCO' : ($skill->esco_match === 'broader' ? ' · konsep ESCO (lebih umum)' : '') }}{{ $skill->onet_example ? ' · O*NET: ' . $skill->onet_example : '' }}">
    @if (isset($mySkills) && $mySkills !== [])<i class="bi bi-{{ $ok ? 'check-circle-fill' : 'x-circle' }}"></i>@endif
    {{ $skill->name }} <small>≥{{ $skill->pivot->min_level }}</small>
</span>
