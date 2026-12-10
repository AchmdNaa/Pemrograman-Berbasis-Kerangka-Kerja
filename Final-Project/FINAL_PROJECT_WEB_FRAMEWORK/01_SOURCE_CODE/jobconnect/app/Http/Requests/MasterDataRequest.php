<?php

namespace App\Http\Requests;

use App\Support\MasterData;

/**
 * Satu Form Request untuk 7 jenis data master. Aturan validasi diambil dari
 * konfigurasi App\Support\MasterData sesuai parameter {resource} di URL.
 */
class MasterDataRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $cfg = MasterData::get($this->route('resource'));
        $merge = [];
        foreach ($cfg['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'money') {
                $merge[$name] = $this->cleanNumber($this->input($name));
            }
            if (is_string($this->input($name))) {
                $merge[$name] ??= trim($this->input($name));
            }
        }
        if (isset($cfg['pivot'])) {
            $merge['links'] = collect($this->input('links', []))->filter(fn ($r) => filled($r['id'] ?? null))->values()->all();
        }
        $this->merge($merge);
    }

    public function rules(): array
    {
        $cfg = MasterData::get($this->route('resource'));
        $id = $this->route('id');
        $rules = [];
        foreach ($cfg['fields'] as $name => $f) {
            $rules[$name] = array_map(fn ($r) => str_replace('{id}', (string) ($id ?? 'NULL'), $r), $f['rules']);
        }
        if ($p = $cfg['pivot'] ?? null) {
            $rules['links'] = ['array', 'max:30'];
            $rules['links.*.id'] = ['required', 'integer', 'distinct', 'exists:' . $p['table'] . ',id'];
            if ($id && ($p['self'] ?? false)) {
                $rules['links.*.id'][] = 'not_in:' . $id; // skill tidak boleh menjadi prasyarat dirinya sendiri
            }
            foreach ($p['extra'] ?? [] as $col => $extra) {
                $rules["links.*.{$col}"] = $extra['rules'];
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return ['links.*.id.distinct' => 'Item yang sama dipilih lebih dari sekali.', 'links.*.id.not_in' => 'Skill tidak boleh menjadi prasyarat bagi dirinya sendiri.'];
    }

    public function attributes(): array
    {
        $cfg = MasterData::get($this->route('resource'));
        $attrs = collect($cfg['fields'])->map(fn ($f) => strtolower($f['label']))->all();
        if ($p = $cfg['pivot'] ?? null) {
            $attrs['links.*.id'] = strtolower($p['label']);
            foreach ($p['extra'] ?? [] as $col => $extra) {
                $attrs["links.*.{$col}"] = strtolower($extra['label']);
            }
        }

        return $attrs;
    }
}
