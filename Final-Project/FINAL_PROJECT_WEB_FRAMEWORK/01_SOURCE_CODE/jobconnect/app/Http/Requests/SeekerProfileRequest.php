<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class SeekerProfileRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['expected_salary' => $this->cleanNumber($this->input('expected_salary')), 'gpa' => str_replace(',', '.', (string) $this->input('gpa')) ?: null]);
    }

    public function rules(): array
    {
        $year = (int) date('Y');

        return [
            'headline'         => ['required', 'string', 'max:150'],
            'city_id'          => ['required', 'integer', 'exists:cities,id'],
            'education_id'     => ['required', 'integer', 'exists:educations,id'],
            'seeker_type'      => ['required', Rule::in(['fresh_graduate', 'profesional'])],
            'birth_date'       => ['nullable', 'date', 'before:-15 years'],
            'gender'           => ['nullable', Rule::in(['L', 'P'])],
            'graduation_year'  => ['nullable', 'integer', 'min:1980', 'max:' . ($year + 6)],
            'gpa'              => ['nullable', 'numeric', 'between:0,4'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:50'],
            'expected_salary'  => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'summary'          => ['nullable', 'string', 'max:2000'],
            'cv'               => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return ['birth_date.before' => 'Usia minimal 15 tahun.', 'cv.max' => 'Ukuran CV maksimal 2 MB.', 'gpa.between' => 'IPK harus antara 0,00 dan 4,00.'];
    }

    public function attributes(): array
    {
        return ['headline' => 'judul profil', 'city_id' => 'kota', 'education_id' => 'pendidikan', 'seeker_type' => 'status pencari kerja',
            'graduation_year' => 'tahun lulus', 'gpa' => 'IPK', 'years_experience' => 'pengalaman kerja', 'expected_salary' => 'gaji yang diharapkan', 'cv' => 'CV'];
    }
}
