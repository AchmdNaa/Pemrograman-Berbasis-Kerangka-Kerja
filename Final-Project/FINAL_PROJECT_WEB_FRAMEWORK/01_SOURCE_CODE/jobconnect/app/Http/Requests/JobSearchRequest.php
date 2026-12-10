<?php

namespace App\Http\Requests;

use App\Models\JobPosting;
use Illuminate\Validation\Rule;

/** A7: filter lowongan — kota, kategori, tipe kerja, gaji. */
class JobSearchRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['salary' => $this->cleanNumber($this->input('salary'))]);
    }

    public function rules(): array
    {
        return [
            'q'        => ['nullable', 'string', 'max:100'],
            'city'     => ['nullable', 'integer', 'exists:cities,id'],
            'category' => ['nullable', 'string', 'max:120'],
            'type'     => ['nullable', Rule::in(array_keys(JobPosting::TYPES))],
            'mode'     => ['nullable', Rule::in(array_keys(JobPosting::MODES))],
            'salary'   => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'sort'     => ['nullable', 'in:latest,salary,deadline'],
        ];
    }

    public function attributes(): array
    {
        return ['city' => 'kota', 'category' => 'kategori', 'type' => 'tipe kerja', 'mode' => 'sistem kerja', 'salary' => 'gaji minimal'];
    }
}
