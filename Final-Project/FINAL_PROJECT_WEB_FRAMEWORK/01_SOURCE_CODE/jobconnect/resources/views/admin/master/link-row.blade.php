<div class="link-row d-flex gap-2 align-items-start py-1">
    <div class="flex-grow-1">
        <select class="form-select form-select-sm @error("links.$i.id") is-invalid @enderror" name="links[{{ $i }}][id]" aria-label="{{ $p['label'] }}">
            <option value="">- Pilih -</option>
            @foreach ($pivotOptions as $id => $name)<option value="{{ $id }}" @selected((int) ($row['id'] ?? 0) === $id)>{{ $name }}</option>@endforeach
        </select>
        @error("links.$i.id")<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @foreach ($p['extra'] ?? [] as $col => $extra)
        <div style="width: 170px">
            <select class="form-select form-select-sm @error("links.$i.$col") is-invalid @enderror" name="links[{{ $i }}][{{ $col }}]" aria-label="{{ $extra['label'] }}">
                @foreach ($extra['options'] as $k => $v)<option value="{{ $k }}" @selected((string) ($row[$col] ?? $extra['default']) === (string) $k)>{{ $v }}</option>@endforeach
            </select>
        </div>
    @endforeach
    <button type="button" class="btn btn-sm btn-light text-danger remove-row" title="Hapus"><i class="bi bi-x-lg"></i></button>
</div>
