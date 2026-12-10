<?php

namespace App\Http\Controllers\Graph;

use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Q8 / B9 — Pekerjaan alternatif paling mirip (Node Similarity). */
class SimilarJobController extends GraphController
{
    public function index(Request $request): View
    {
        $jobs = JobCategory::orderBy('name')->get();
        $job = $jobs->firstWhere('id', $request->integer('pekerjaan')) ?? $jobs->firstWhere('name', 'Data Analyst') ?? $jobs->first();

        return view('graph.similar-jobs', ['jobs' => $jobs, 'job' => $job] + $this->attempt(fn () => $this->queries->q8($job->id, $job->name)));
    }
}
