<?php

namespace App\Http\Requests;

/** US2: skill dipilih dari daftar master, level 1–5. */
class SeekerSkillsRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        // Buang baris kosong dari form dinamis
        $rows = collect($this->input('skills', []))->filter(fn ($r) => filled($r['skill_id'] ?? null))->values()->all();
        $this->merge(['skills' => $rows]);
    }

    public function rules(): array
    {
        return [
            'skills'            => ['array', 'max:30'],
            'skills.*.skill_id' => ['required', 'integer', 'distinct', 'exists:skills,id'],
            'skills.*.level'    => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return ['skills.*.skill_id.distinct' => 'Skill yang sama dipilih lebih dari sekali.', 'skills.*.level.between' => 'Level skill harus 1 sampai 5.'];
    }

    public function attributes(): array
    {
        return ['skills.*.skill_id' => 'skill', 'skills.*.level' => 'level skill'];
    }
}
