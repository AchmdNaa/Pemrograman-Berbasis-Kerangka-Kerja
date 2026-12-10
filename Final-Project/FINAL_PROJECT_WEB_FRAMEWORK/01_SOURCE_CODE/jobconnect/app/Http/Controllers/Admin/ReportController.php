<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Services\ReportService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/** US10: laporan bisa difilter per periode dan diunduh PDF/Excel. */
class ReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(ReportFilterRequest $request): View
    {
        [$from, $to] = $request->period();

        return view('reports.index', $this->reports->build($from, $to) + ['routePrefix' => 'admin.reports']);
    }

    public function download(ReportFilterRequest $request, string $format): Response
    {
        [$from, $to] = $request->period();
        $data = $this->reports->build($from, $to);

        return $format === 'pdf' ? $this->reports->pdf($data) : $this->reports->xlsx($data);
    }
}
