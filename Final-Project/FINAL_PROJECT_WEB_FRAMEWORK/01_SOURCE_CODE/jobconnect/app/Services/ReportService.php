<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Company;
use App\Models\JobPosting;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Carbon;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Laporan A10: lowongan aktif, lamaran per status, pelamar per perusahaan.
 * Admin melihat seluruh platform; perusahaan hanya datanya sendiri.
 * Keluaran: halaman web, PDF (dompdf), Excel .xlsx (OpenSpout).
 */
class ReportService
{
    public function build(Carbon $from, Carbon $to, ?Company $company = null): array
    {
        $scope = fn ($q) => $company ? $q->where('company_id', $company->id) : $q;

        $apps = Application::query()->whereBetween('applied_at', [$from, $to])
            ->when($company, fn ($q) => $q->whereHas('jobPosting', fn ($p) => $p->where('company_id', $company->id)));

        $statusCounts = (clone $apps)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $total = (int) $statusCounts->sum();
        $byStatus = collect(Application::STATUSES)->map(fn ($label, $k) => [
            'key' => $k, 'status' => $label, 'jumlah' => (int) ($statusCounts[$k] ?? 0),
            'persen' => $total ? round(($statusCounts[$k] ?? 0) / $total * 100, 1) : 0,
        ])->values()->all();

        // Lowongan yang aktif pada periode (dibuka dan masa tayang beririsan dengan periode)
        $activePostings = JobPosting::query()->tap($scope)->with(['company', 'category', 'city'])
            ->where('status', 'open')->whereDate('posted_at', '<=', $to)->whereDate('deadline', '>=', $from)
            ->withCount(['applications', 'applications as diterima_count' => fn ($q) => $q->where('status', 'diterima')])
            ->orderBy('posted_at')->get()
            ->map(fn ($p) => [
                'judul' => $p->title, 'perusahaan' => $p->company->name, 'kategori' => $p->category->name, 'kota' => $p->city->name,
                'tipe' => $p->typeLabel(), 'posting' => $p->posted_at?->format('d/m/Y'), 'batas' => $p->deadline->format('d/m/Y'),
                'pelamar' => $p->applications_count, 'diterima' => $p->diterima_count,
            ])->all();

        // Pelamar per perusahaan (atau per lowongan untuk laporan perusahaan)
        $perCompany = Application::query()->whereBetween('applications.applied_at', [$from, $to])
            ->join('job_postings', 'job_postings.id', '=', 'applications.job_posting_id')
            ->join('companies', 'companies.id', '=', 'job_postings.company_id')
            ->when($company, fn ($q) => $q->where('companies.id', $company->id))
            ->groupBy($company ? ['job_postings.id', 'job_postings.title'] : ['companies.id', 'companies.name'])
            ->selectRaw(($company ? 'job_postings.title' : 'companies.name') . ' AS nama, COUNT(*) AS total')
            ->selectRaw("SUM(CASE WHEN applications.status = 'dikirim' THEN 1 ELSE 0 END) AS dikirim")
            ->selectRaw("SUM(CASE WHEN applications.status = 'diproses' THEN 1 ELSE 0 END) AS diproses")
            ->selectRaw("SUM(CASE WHEN applications.status = 'wawancara' THEN 1 ELSE 0 END) AS wawancara")
            ->selectRaw("SUM(CASE WHEN applications.status = 'diterima' THEN 1 ELSE 0 END) AS diterima")
            ->selectRaw("SUM(CASE WHEN applications.status = 'ditolak' THEN 1 ELSE 0 END) AS ditolak")
            ->orderByDesc('total')->get()->map(fn ($r) => array_map(fn ($v) => is_numeric($v) ? (int) $v : $v, $r->toArray()))->all();

        return [
            'from' => $from, 'to' => $to, 'company' => $company,
            'summary' => [
                'Lamaran masuk' => $total,
                'Diterima' => (int) ($statusCounts['diterima'] ?? 0),
                'Tingkat penerimaan' => ($total ? round(($statusCounts['diterima'] ?? 0) / $total * 100, 1) : 0) . '%',
                'Lowongan aktif' => count($activePostings),
            ],
            'byStatus' => $byStatus, 'activePostings' => $activePostings, 'perCompany' => $perCompany,
            'perLabel' => $company ? 'Lowongan' : 'Perusahaan',
        ];
    }

    public function pdf(array $data): Response
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);           // jangan ambil sumber dari internet
        $options->set('defaultFont', 'DejaVu Sans');
        $options->setChroot(base_path());
        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('reports.pdf', $data)->render());
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $this->filename($data, 'pdf') . '"',
        ]);
    }

    public function xlsx(array $data): BinaryFileResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'jc') . '.xlsx';
        $writer = new Writer();
        $writer->openToFile($path);
        $bold = (new Style())->setFontBold()->setBackgroundColor('CCFBF1');
        $title = (new Style())->setFontBold()->setFontSize(14);
        $cell = fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v; // cegah formula injection

        $sheet = $writer->getCurrentSheet();
        $sheet->setName('Ringkasan');
        $writer->addRow(Row::fromValues(['Laporan Rekrutmen JobConnect' . ($data['company'] ? ' — ' . $data['company']->name : '')], $title));
        $writer->addRow(Row::fromValues(['Periode', $data['from']->format('d/m/Y') . ' – ' . $data['to']->format('d/m/Y')]));
        $writer->addRow(Row::fromValues([]));
        foreach ($data['summary'] as $k => $v) {
            $writer->addRow(Row::fromValues([$k, $v]));
        }
        $writer->addRow(Row::fromValues([]));
        $writer->addRow(Row::fromValues(['Status', 'Jumlah', 'Persen (%)'], $bold));
        foreach ($data['byStatus'] as $s) {
            $writer->addRow(Row::fromValues([$s['status'], $s['jumlah'], $s['persen']]));
        }

        $writer->addNewSheetAndMakeItCurrent()->setName('Lowongan Aktif');
        $writer->addRow(Row::fromValues(['Judul', 'Perusahaan', 'Kategori', 'Kota', 'Tipe', 'Tanggal Posting', 'Batas', 'Pelamar', 'Diterima'], $bold));
        foreach ($data['activePostings'] as $p) {
            $writer->addRow(Row::fromValues(array_map($cell, array_values($p))));
        }

        $writer->addNewSheetAndMakeItCurrent()->setName('Pelamar per ' . $data['perLabel']);
        $writer->addRow(Row::fromValues([$data['perLabel'], 'Total', 'Dikirim', 'Diproses', 'Wawancara', 'Diterima', 'Ditolak'], $bold));
        foreach ($data['perCompany'] as $r) {
            $writer->addRow(Row::fromValues(array_map($cell, [$r['nama'], $r['total'], $r['dikirim'], $r['diproses'], $r['wawancara'], $r['diterima'], $r['ditolak']])));
        }
        $writer->close();

        return response()->download($path, $this->filename($data, 'xlsx'))->deleteFileAfterSend();
    }

    private function filename(array $data, string $ext): string
    {
        $prefix = $data['company'] ? 'laporan-' . $data['company']->slug : 'laporan-jobconnect';

        return "{$prefix}-{$data['from']->format('Ymd')}-{$data['to']->format('Ymd')}.{$ext}";
    }
}
