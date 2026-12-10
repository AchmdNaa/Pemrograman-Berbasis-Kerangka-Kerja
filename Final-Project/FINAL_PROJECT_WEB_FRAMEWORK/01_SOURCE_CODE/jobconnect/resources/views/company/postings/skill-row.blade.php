<div class="skill-row row g-2 align-items-start py-2">
    <div class="col-12 col-md">
        <select class="form-select form-select-sm @error("skills.$i.skill_id") is-invalid @enderror" name="skills[{{ $i }}][skill_id]" aria-label="Skill">
            <option value="">- Pilih skill -</option>
            @foreach ($skillGroups as $cat => $list)
                <optgroup label="{{ \App\Models\Skill::CATEGORIES[$cat] }}">@foreach ($list as $s)<option value="{{ $s->id }}" @selected((int) ($row['skill_id'] ?? 0) === $s->id)>{{ $s->name }}</option>@endforeach</optgroup>
            @endforeach
        </select>
        @error("skills.$i.skill_id")<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-auto" style="width:110px">
        <input type="hidden" name="skills[{{ $i }}][is_required]" value="0">
        <div class="form-check form-switch mt-1"><input class="form-check-input" type="checkbox" role="switch" name="skills[{{ $i }}][is_required]" value="1" id="req{{ $i }}" @checked(filter_var($row['is_required'] ?? false, FILTER_VALIDATE_BOOLEAN))><label class="form-check-label small" for="req{{ $i }}">Wajib</label></div>
    </div>
    <div class="col-auto" style="width:150px">
        <select class="form-select form-select-sm @error("skills.$i.min_level") is-invalid @enderror" name="skills[{{ $i }}][min_level]" aria-label="Level minimum">
            @foreach (\App\Models\Skill::LEVELS as $l => $label)<option value="{{ $l }}" @selected((int) ($row['min_level'] ?? 2) === $l)>{{ $l }} – {{ $label }}</option>@endforeach
        </select>
    </div>
    <div class="col-auto" style="width:40px"><button type="button" class="btn btn-sm btn-light text-danger remove-row" title="Hapus"><i class="bi bi-x-lg"></i></button></div>
</div>
