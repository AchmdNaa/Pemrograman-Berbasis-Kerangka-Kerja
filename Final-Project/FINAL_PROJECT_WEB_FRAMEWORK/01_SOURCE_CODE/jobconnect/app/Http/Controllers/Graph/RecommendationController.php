<?php

namespace App\Http\Controllers\Graph;

use Illuminate\Http\Request;
use Illuminate\View\View;

/** Q1 / B2 — Rekomendasi lowongan dengan skor kecocokan (US3). */
class RecommendationController extends GraphController
{
    public function index(Request $request): View
    {
        $profile = $request->user()->seekerProfile()->withCount('skills')->firstOrFail();
        $appliedIds = $profile->applications()->pluck('job_posting_id')->all();

        return view('graph.recommendations', [
            'profile' => $profile, 'appliedIds' => $appliedIds,
        ] + $this->attempt(fn () => $this->queries->q1($profile->id, 15)));
    }
}
