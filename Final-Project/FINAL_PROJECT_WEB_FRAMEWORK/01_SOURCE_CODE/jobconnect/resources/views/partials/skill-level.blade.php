{{-- Indikator level skill 1–5: @include('partials.skill-level', ['level' => 3, 'min' => null]) --}}
<span class="skill-dots" title="Level {{ $level }} – {{ \App\Models\Skill::LEVELS[$level] ?? '' }}">
    @for ($i = 1; $i <= 5; $i++)<i class="{{ $i <= $level ? 'on' : '' }} {{ isset($min) && $i <= $min && $i > $level ? 'need' : '' }}"></i>@endfor
</span>
