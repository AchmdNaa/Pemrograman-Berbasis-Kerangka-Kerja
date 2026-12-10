<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Dasar Form Request: otorisasi peran dicek oleh middleware & policy. */
abstract class BaseRequest extends FormRequest
{
    public const PHONE_REGEX = '/^(\+62|0)8[0-9]{8,12}$/';

    public function authorize(): bool
    {
        return true;
    }

    /** Ubah "7.500.000" menjadi 7500000. */
    protected function cleanNumber(mixed $v): ?string
    {
        return $v === null || $v === '' ? null : preg_replace('/[^0-9]/', '', (string) $v);
    }
}
