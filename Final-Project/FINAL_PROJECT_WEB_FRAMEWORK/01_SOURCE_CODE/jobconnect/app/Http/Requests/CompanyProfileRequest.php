<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CompanyProfileRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:150'],
            'industry_id'    => ['required', 'integer', 'exists:industries,id'],
            'city_id'        => ['required', 'integer', 'exists:cities,id'],
            'size'           => ['required', Rule::in(['startup', 'korporasi'])],
            'employee_range' => ['nullable', Rule::in(['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+'])],
            'founded_year'   => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'address'        => ['nullable', 'string', 'max:255'],
            'website'        => ['nullable', 'url:http,https', 'max:255'],
            'description'    => ['nullable', 'string', 'max:3000'],
            // SVG ditolak karena bisa memuat JavaScript (stored XSS)
            'logo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024', 'dimensions:max_width=2000,max_height=2000'],
            'remove_logo'    => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['logo.max' => 'Ukuran logo maksimal 1 MB.'];
    }

    public function attributes(): array
    {
        return ['name' => 'nama perusahaan', 'industry_id' => 'industri', 'city_id' => 'kota', 'size' => 'skala perusahaan',
            'employee_range' => 'jumlah karyawan', 'founded_year' => 'tahun berdiri'];
    }
}
