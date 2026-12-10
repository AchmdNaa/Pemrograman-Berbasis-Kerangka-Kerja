<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email'))), 'is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name'         => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user?->id)],
            'phone'        => ['nullable', 'regex:' . self::PHONE_REGEX],
            'role'         => [$user ? 'nullable' : 'required', Rule::in(array_keys(User::ROLES))],
            'company_name' => ['nullable', Rule::requiredIf(! $user && $this->input('role') === 'company'), 'string', 'max:150'],
            'password'     => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
            'is_active'    => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Format nomor HP tidak valid (contoh: 081234567890).'];
    }

    public function attributes(): array
    {
        return ['company_name' => 'nama perusahaan'];
    }
}
