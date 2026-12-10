<?php

namespace App\Http\Requests;

class PostingStatusRequest extends BaseRequest
{
    public function rules(): array
    {
        return ['status' => ['required', 'in:open,closed']];
    }
}
