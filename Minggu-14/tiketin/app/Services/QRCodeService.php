<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;

/** Generate QR Code (FR-047) memakai library endroid/qr-code */
class QRCodeService
{
    /** Return data URI PNG, bisa langsung dipakai di <img src="..."> (termasuk di PDF Dompdf) */
    public function dataUri(string $data, int $size = 260): string
    {
        $builder = new Builder(
            writer: new PngWriter(),
            data: $data,
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size,
            margin: 8,
        );

        return $builder->build()->getDataUri();
    }
}
