<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ReportService;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Services\PdfService;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/** Reporting (FR-061 .. FR-067): tampilan web, export PDF (Dompdf), Excel .xlsx (PhpSpreadsheet), dan CSV */
class ReportController extends BaseController
{
    private const TYPES = [
        'events'       => 'Daftar Acara',
        'sales'        => 'Penjualan & Pendapatan per Event',
        'payments'     => 'Transaksi Pembayaran',
        'categories'   => 'Penjualan per Kategori Tiket',
        'participants' => 'Daftar Peserta & Kehadiran',
        'attendance'   => 'Rekap Kehadiran',
    ];

    private function data(string $type): array
    {
        $svc  = new ReportService();
        $ids  = $this->scopedEventIds();
        $from = $this->request->getGet('from');
        $to   = $this->request->getGet('to');
        $from = $from && strtotime($from) ? date('Y-m-d', strtotime($from)) : null;
        $to   = $to && strtotime($to) ? date('Y-m-d', strtotime($to)) : null;

        return match ($type) {
            'events'       => $svc->events($ids),
            'sales'        => $svc->salesByEvent($ids, $from, $to),
            'payments'     => $svc->payments($ids, $from, $to),
            'categories'   => $svc->salesByCategory($ids),
            'participants' => $svc->participants($ids),
            'attendance'   => $svc->attendance($ids),
        };
    }

    public function index()
    {
        $type = (string) ($this->request->getGet('type') ?: 'sales');
        if (! isset(self::TYPES[$type])) {
            $type = 'sales';
        }

        return view('admin/reports/index', [
            'title' => 'Laporan', 'types' => self::TYPES, 'type' => $type, 'rows' => $this->data($type),
            'from'  => $this->request->getGet('from'), 'to' => $this->request->getGet('to'),
        ]);
    }

    public function export(string $type, string $format)
    {
        if (! isset(self::TYPES[$type]) || ! in_array($format, ['pdf', 'xlsx', 'csv'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $rows     = $this->data($type);
        $filename = "laporan-{$type}-" . date('Ymd-His');

        if ($format === 'xlsx') {
            return $this->excel(self::TYPES[$type], $rows, $filename);
        }

        if ($format === 'csv') {
            $fh = fopen('php://temp', 'r+');
            fwrite($fh, "\xEF\xBB\xBF"); // BOM supaya Excel baca UTF-8 dengan benar
            if ($rows) {
                fputcsv($fh, array_keys($rows[0]), ',', '"', '\\');
            }
            foreach ($rows as $r) {
                // Cegah CSV/Formula Injection: sel diawali = + - @ bisa dieksekusi Excel sebagai formula
                $r = array_map(static fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, $r);
                fputcsv($fh, $r, ',', '"', '\\');
            }
            rewind($fh);

            return $this->response->setHeader('Content-Type', 'text/csv; charset=UTF-8')
                ->setHeader('Content-Disposition', "attachment; filename=\"{$filename}.csv\"")
                ->setBody(stream_get_contents($fh));
        }

        $pdf = (new PdfService())->render(view('admin/reports/pdf', ['title' => self::TYPES[$type], 'rows' => $rows]), 'A4', 'landscape');

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "attachment; filename=\"{$filename}.pdf\"")
            ->setBody($pdf);
    }

    /** Export Excel .xlsx pakai PhpSpreadsheet (PRD 7.2) */
    private function excel(string $title, array $rows, string $filename)
    {
        $book  = new Spreadsheet();
        $sheet = $book->getActiveSheet();
        $sheet->setTitle(mb_substr(preg_replace('/[^\w ]/u', '', $title), 0, 31));
        $sheet->setCellValue('A1', 'TIKETIN - ' . $title);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        if ($rows) {
            $headers = array_keys($rows[0]);
            $sheet->fromArray($headers, null, 'A3');
            $last = Coordinate::stringFromColumnIndex(count($headers));
            $sheet->getStyle("A3:{$last}3")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet->getStyle("A3:{$last}3")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('123B72');

            $r = 4;
            foreach ($rows as $row) {
                $c = 1;
                foreach ($row as $value) {
                    $cell = Coordinate::stringFromColumnIndex($c++) . $r;
                    if (is_numeric($value) && ! preg_match('/^0\d/', (string) $value)) {
                        $sheet->setCellValue($cell, $value + 0);
                    } else {
                        // setCellValueExplicit tipe STRING: teks "=HYPERLINK(...)" tidak akan dianggap formula
                        $sheet->setCellValueExplicit($cell, (string) $value, DataType::TYPE_STRING);
                    }
                }
                $r++;
            }
            foreach (range(1, count($headers)) as $i) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
            }
        }

        $tmp = tempnam(WRITEPATH . 'cache', 'xlsx');
        (new Xlsx($book))->save($tmp);
        $content = file_get_contents($tmp);
        @unlink($tmp);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', "attachment; filename=\"{$filename}.xlsx\"")
            ->setBody($content);
    }
}
