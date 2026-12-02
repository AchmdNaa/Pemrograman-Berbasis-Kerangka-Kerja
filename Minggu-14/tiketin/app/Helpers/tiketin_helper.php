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

if (! function_exists('tgl_id')) {
    /** Format tanggal gaya mockup: "Sab, 12 Apr 2026" */
    function tgl_id(?string $date): string
    {
        if (! $date) {
            return '-';
        }
        $ts     = strtotime($date);
        $hari   = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $bulan  = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $hari[(int) date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}

if (! function_exists('category_icon')) {
    /** Ikon Bootstrap Icons per kategori (untuk pill filter & placeholder poster) */
    function category_icon(?string $name): string
    {
        $name = strtolower((string) $name);
        foreach (['konser' => 'music-note-beamed', 'musik' => 'music-note-beamed', 'seminar' => 'easel', 'workshop' => 'easel',
            'festival' => 'balloon', 'pameran' => 'balloon', 'olahraga' => 'trophy', 'pendidikan' => 'mortarboard',
            'komunitas' => 'people'] as $key => $icon) {
            if (str_contains($name, $key)) {
                return $icon;
            }
        }

        return 'grid';
    }
}

if (! function_exists('nav_categories')) {
    /** Kategori untuk dropdown navbar. Di-cache 5 menit supaya tidak query di setiap request. */
    function nav_categories(): array
    {
        $cached = cache('nav_categories');
        if (is_array($cached)) {
            return $cached;
        }
        try {
            $rows = model(\App\Models\EventCategoryModel::class)->orderBy('id')->findAll();
        } catch (\Throwable) {
            $rows = [];
        }
        cache()->save('nav_categories', $rows, 300);

        return $rows;
    }
}
