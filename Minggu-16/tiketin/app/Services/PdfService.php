<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

/** Pembungkus Dompdf supaya konfigurasi aman dipakai di satu tempat */
class PdfService
{
    public function render(string $html, string $paper = 'A4', string $orientation = 'portrait'): string
    {
        $options = new Options();
        $options->setIsRemoteEnabled(false); // jangan izinkan fetch URL luar (cegah SSRF)
        $options->setDefaultFont('DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        return $dompdf->output();
    }
}
