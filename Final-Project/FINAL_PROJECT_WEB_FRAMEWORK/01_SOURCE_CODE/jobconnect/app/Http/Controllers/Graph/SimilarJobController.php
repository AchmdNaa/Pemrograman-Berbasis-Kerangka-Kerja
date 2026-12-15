<?php

namespace App\Http\Controllers\Graph;

use Illuminate\Http\Request;
use Illuminate\View\View;

/** Q8 / B9 — Rekomendasi pivot karier personal berbasis rantai prasyarat & peluang pasar. */
class SimilarJobController extends GraphController
{
    public function index(Request $request): View
    {
        $profile = $request->user()->seekerProfile()->withCount('skills')->firstOrFail();

        return view('graph.similar-jobs', [
            'profile' => $profile,
        ] + $this->attempt(fn () => $this->queries->q8($profile->id, 7)));
    }
}
