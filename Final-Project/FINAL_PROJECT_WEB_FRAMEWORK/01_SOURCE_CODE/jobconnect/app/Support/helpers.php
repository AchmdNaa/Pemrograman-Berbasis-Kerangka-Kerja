<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $value): string
    {
        return 'Rp' . number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    /** Format tanggal Indonesia, contoh: 10 Des 2026 */
    function tgl($date, string $format = 'd M Y'): string
    {
        return $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat($format) : '-';
    }
}
