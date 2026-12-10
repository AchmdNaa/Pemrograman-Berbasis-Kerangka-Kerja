<div class="skill-row d-flex gap-2 align-items-start py-2">
    <div class="flex-grow-1">
        <select class="form-select form-select-sm @error("skills.$i.skill_id") is-invalid @enderror" name="skills[{{ $i }}][skill_id]" aria-label="Skill">
            <option value="">- Pilih skill -</option>
            @foreach ($skillGroups as $cat => $list)
                <optgroup label="{{ \App\Models\Skill::CATEGORIES[$cat] }}">
                    @foreach ($list as $s)<option value="{{ $s->id }}" @selected((int) ($row['skill_id'] ?? 0) === $s->id)>{{ $s->name }}</option>@endforeach
                </optgroup>
            @endforeach
        </select>
        @error("skills.$i.skill_id")<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div style="width: 160px">
        <select class="form-select form-select-sm @error("skills.$i.level") is-invalid @enderror" name="skills[{{ $i }}][level]" aria-label="Level">
            @foreach (\App\Models\Skill::LEVELS as $l => $label)<option value="{{ $l }}" @selected((int) ($row['level'] ?? 3) === $l)>{{ $l }} – {{ $label }}</option>@endforeach
        </select>
        @error("skills.$i.level")<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="button" class="btn btn-sm btn-light text-danger remove-row" title="Hapus"><i class="bi bi-x-lg"></i></button>
</div>
