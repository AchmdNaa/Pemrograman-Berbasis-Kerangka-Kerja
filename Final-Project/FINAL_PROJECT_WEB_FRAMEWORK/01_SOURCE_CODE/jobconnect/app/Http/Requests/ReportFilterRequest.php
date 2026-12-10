<?php

namespace App\Http\Requests;

class ReportFilterRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }

    public function messages(): array
    {
        return ['to.after_or_equal' => 'Tanggal akhir harus setelah tanggal awal.'];
    }

    public function attributes(): array
    {
        return ['from' => 'tanggal awal', 'to' => 'tanggal akhir'];
    }

    /** @return array{0: \Illuminate\Support\Carbon, 1: \Illuminate\Support\Carbon} */
    public function period(): array
    {
        $from = $this->filled('from') ? \Illuminate\Support\Carbon::parse($this->input('from'))->startOfDay() : today()->subDays(29);
        $to = $this->filled('to') ? \Illuminate\Support\Carbon::parse($this->input('to'))->endOfDay() : today()->endOfDay();

        return [$from, $to];
    }
}
