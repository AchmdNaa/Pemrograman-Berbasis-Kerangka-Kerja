<?php

namespace App\Http\Controllers\Graph;

use App\Models\JobCategory;
use App\Services\Graph\GraphSyncService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Q2 / B3 — Skill gap ke pekerjaan target + kursus termurah + sertifikasi (US4). */
class SkillGapController extends GraphController
{
    public function index(Request $request): View
    {
        $profile = $request->user()->seekerProfile;
        $jobs = JobCategory::orderBy('name')->get();
        $target = $jobs->firstWhere('id', $request->integer('pekerjaan')) ?? $jobs->firstWhere('name', 'Data Analyst') ?? $jobs->first();

        return view('graph.skill-gap', [
            'jobs' => $jobs, 'target' => $target, 'targetLevel' => GraphSyncService::TARGET_LEVEL[$target->career_level],
        ] + $this->attempt(fn () => $this->queries->q2($profile->id, $target->id)));
    }
}
