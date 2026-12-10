<?php

namespace App\Http\Controllers\Graph;

use App\Models\JobCategory;
use App\Services\Graph\GraphSyncService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Q5 / B6 — Jalur karier tercepat dengan Dijkstra (US6). */
class CareerPathController extends GraphController
{
    public function index(Request $request): View
    {
        $jobs = JobCategory::orderBy('name')->get()->sortBy(fn ($j) => GraphSyncService::LEVEL_NUM[$j->career_level])->values();
        $from = $jobs->firstWhere('id', $request->integer('asal')) ?? $jobs->firstWhere('name', 'Junior Data Analyst') ?? $jobs->first();
        $to = $jobs->firstWhere('id', $request->integer('tujuan')) ?? $jobs->firstWhere('name', 'Machine Learning Engineer') ?? $jobs->last();

        $data = ['jobs' => $jobs, 'from' => $from, 'to' => $to];
        if ($from->id === $to->id) {
            return view('graph.career-path', $data + ['result' => null, 'error' => 'Pilih pekerjaan asal dan tujuan yang berbeda.', 'ms' => null]);
        }

        return view('graph.career-path', $data + $this->attempt(fn () => $this->queries->q5($from->id, $to->id)));
    }
}
