<?php

namespace App\Http\Requests;

class ApplyRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'cover_letter' => ['required', 'string', 'min:50', 'max:3000'],
            'cv_source'    => ['required', 'in:profile,upload'],
            'cv'           => ['required_if:cv_source,upload', 'nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return ['cv.required_if' => 'Silakan unggah CV (PDF).', 'cv.max' => 'Ukuran CV maksimal 2 MB.'];
    }

    public function attributes(): array
    {
        return ['cover_letter' => 'surat lamaran', 'cv' => 'CV'];
    }
}
