<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        $company = $this->input('role') === 'company';

        return [
            'role'             => ['required', Rule::in(['seeker', 'company'])], // admin tidak bisa daftar dari publik
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'            => ['required', 'regex:' . self::PHONE_REGEX],
            'password'         => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'company_name'     => [Rule::requiredIf($company), 'nullable', 'string', 'max:150'],
            'industry_id'      => [Rule::requiredIf($company), 'nullable', 'integer', 'exists:industries,id'],
            'city_id'          => [Rule::requiredIf($company), 'nullable', 'integer', 'exists:cities,id'],
            'terms'            => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Format nomor HP tidak valid (contoh: 081234567890).', 'terms.accepted' => 'Anda harus menyetujui syarat & ketentuan.'];
    }

    public function attributes(): array
    {
        return ['company_name' => 'nama perusahaan', 'industry_id' => 'industri', 'city_id' => 'kota'];
    }
}
