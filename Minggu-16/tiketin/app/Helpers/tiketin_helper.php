<?php

if (! function_exists('rupiah')) {
    function rupiah($value): string
    {
        return 'Rp' . number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('status_badge')) {
    /** Badge Bootstrap untuk status. Output sudah di-escape. */
    function status_badge(?string $status): string
    {
        $map = [
            'Paid' => 'success', 'Valid' => 'success', 'published' => 'success', 'active' => 'success', 'success' => 'success',
            'Pending' => 'warning', 'draft' => 'secondary',
            'Used' => 'primary',
            'Expired' => 'dark', 'Cancelled' => 'danger', 'Failed' => 'danger', 'inactive' => 'danger', 'archived' => 'dark',
            'Refunded' => 'info',
        ];
        $color = $map[$status] ?? 'secondary';

        return '<span class="badge text-bg-' . $color . '">' . esc($status) . '</span>';
    }
}
