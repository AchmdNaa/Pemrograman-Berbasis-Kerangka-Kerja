<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150', Rule::unique('users')->ignore($this->user()->id)],
            'phone'            => ['nullable', 'regex:' . self::PHONE_REGEX],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password'         => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Format nomor HP tidak valid (contoh: 081234567890).', 'current_password.current_password' => 'Password saat ini salah.'];
    }

    public function attributes(): array
    {
        return ['current_password' => 'password saat ini'];
    }
}
