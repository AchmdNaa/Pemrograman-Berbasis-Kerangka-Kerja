<span class="logo-box {{ $size ?? '' }}">
    @if ($company->logo)<img src="{{ $company->logoUrl() }}" alt="Logo {{ $company->name }}">@else{{ $company->initials() }}@endif
</span>
