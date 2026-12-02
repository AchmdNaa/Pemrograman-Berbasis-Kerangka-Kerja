<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ReportService;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use Dompdf\Options;

/** Reporting (FR-061 .. FR-067): tampilan web, export PDF (Dompdf) dan CSV (bisa dibuka di Excel) */
class ReportController extends BaseController
{
    private const TYPES = [
        'sales'        => 'Penjualan & Pendapatan per Event',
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
            'sales'        => $svc->salesByEvent($ids, $from, $to),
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
        if (! isset(self::TYPES[$type]) || ! in_array($format, ['pdf', 'csv'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $rows     = $this->data($type);
        $filename = "laporan-{$type}-" . date('Ymd-His');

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

        $options = new Options();
        $options->setIsRemoteEnabled(false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('admin/reports/pdf', ['title' => self::TYPES[$type], 'rows' => $rows]));
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "attachment; filename=\"{$filename}.pdf\"")
            ->setBody($dompdf->output());
    }
}
