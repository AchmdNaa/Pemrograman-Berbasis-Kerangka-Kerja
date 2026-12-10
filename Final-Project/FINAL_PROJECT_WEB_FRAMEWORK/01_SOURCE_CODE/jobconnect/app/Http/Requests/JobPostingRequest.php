<?php

namespace App\Http\Requests;

use App\Models\JobPosting;
use Illuminate\Validation\Rule;

/** US7: lowongan punya minimal 1 skill wajib; gaji minimum ≤ gaji maksimum. */
class JobPostingRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $skills = collect($this->input('skills', []))->filter(fn ($r) => filled($r['skill_id'] ?? null))
            ->map(fn ($r) => ['skill_id' => $r['skill_id'], 'is_required' => filter_var($r['is_required'] ?? false, FILTER_VALIDATE_BOOLEAN), 'min_level' => $r['min_level'] ?? 1])
            ->values()->all();

        $this->merge([
            'salary_min' => $this->cleanNumber($this->input('salary_min')),
            'salary_max' => $this->cleanNumber($this->input('salary_max')),
            'skills'     => $skills,
        ]);
    }

    public function rules(): array
    {
        $deadline = $this->isMethod('post') ? 'after_or_equal:today' : 'date';

        return [
            'title'              => ['required', 'string', 'min:5', 'max:150'],
            'job_category_id'    => ['required', 'integer', 'exists:job_categories,id'],
            'city_id'            => ['required', 'integer', 'exists:cities,id'],
            'work_type'          => ['required', Rule::in(array_keys(JobPosting::TYPES))],
            'work_mode'          => ['required', Rule::in(array_keys(JobPosting::MODES))],
            'salary_min'         => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'salary_max'         => ['nullable', 'integer', 'min:0', 'max:1000000000', 'gte:salary_min'],
            'min_experience'     => ['required', 'integer', 'min:0', 'max:30'],
            'quota'              => ['required', 'integer', 'min:1', 'max:1000'],
            'description'        => ['required', 'string', 'min:30', 'max:5000'],
            'requirements'       => ['nullable', 'string', 'max:5000'],
            'deadline'           => ['required', 'date', $deadline, 'before:+1 year'],
            'status'             => ['required', Rule::in(array_keys(JobPosting::STATUSES))],
            'skills'             => ['required', 'array', 'min:1', 'max:20'],
            'skills.*.skill_id'  => ['required', 'integer', 'distinct', 'exists:skills,id'],
            'skills.*.is_required' => ['boolean'],
            'skills.*.min_level' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if (! collect($this->input('skills', []))->contains(fn ($s) => $s['is_required'])) {
                $v->errors()->add('skills', 'Lowongan harus memiliki minimal 1 skill wajib.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'salary_max.gte'          => 'Gaji maksimal harus lebih besar atau sama dengan gaji minimal.',
            'deadline.after_or_equal' => 'Batas lamaran tidak boleh tanggal yang sudah lewat.',
            'deadline.before'         => 'Batas lamaran maksimal 1 tahun dari sekarang.',
            'skills.required'         => 'Tambahkan minimal 1 skill wajib.',
            'skills.*.skill_id.distinct' => 'Skill yang sama dipilih lebih dari sekali.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul lowongan', 'job_category_id' => 'kategori pekerjaan', 'city_id' => 'kota', 'work_type' => 'tipe kerja',
            'work_mode' => 'sistem kerja', 'salary_min' => 'gaji minimal', 'salary_max' => 'gaji maksimal', 'min_experience' => 'pengalaman minimal',
            'quota' => 'kuota', 'description' => 'deskripsi', 'requirements' => 'persyaratan', 'deadline' => 'batas lamaran',
            'skills.*.skill_id' => 'skill', 'skills.*.min_level' => 'level minimum',
        ];
    }
}
