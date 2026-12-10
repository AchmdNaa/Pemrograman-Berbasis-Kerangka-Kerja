<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ApplicationStatusRequest extends BaseRequest
{
    public function rules(): array
    {
        $application = $this->route('application');

        return [
            'status'             => ['required', Rule::in($application->nextStatuses())],
            'note'               => ['nullable', 'string', 'max:1000', 'required_if:status,ditolak'],
            'interview_at'       => ['nullable', 'required_if:status,wawancara', 'date', 'after:now'],
            'interview_location' => ['nullable', 'required_if:status,wawancara', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in'                      => 'Perubahan status tersebut tidak diizinkan.',
            'note.required_if'               => 'Catatan wajib diisi saat menolak lamaran.',
            'interview_at.required_if'       => 'Jadwal wawancara wajib diisi.',
            'interview_at.after'             => 'Jadwal wawancara harus setelah waktu sekarang.',
            'interview_location.required_if' => 'Lokasi/link wawancara wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return ['note' => 'catatan', 'interview_at' => 'jadwal wawancara', 'interview_location' => 'lokasi wawancara'];
    }
}
