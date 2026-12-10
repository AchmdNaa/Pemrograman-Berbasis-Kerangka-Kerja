<?php

namespace App\Http\Controllers\Graph;

use App\Models\Industry;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Dashboard pasar kerja (US11): Q3 skill dicari per industri, Q4 skill langka, Q6 kota kekurangan talenta, Q7 skill strategis. */
class MarketController extends GraphController
{
    public function index(Request $request): View
    {
        $industries = Industry::orderBy('name')->pluck('name', 'id');
        $skills = Skill::where('type', 'hard')->orderBy('name')->pluck('name', 'id');
        $industry = $industries->has($request->integer('industri')) ? $request->integer('industri') : null;
        $skill = $skills->has($request->integer('skill')) ? $request->integer('skill') : null;

        return view('graph.market', [
            'industries' => $industries, 'skills' => $skills, 'industry' => $industry, 'skill' => $skill,
            'q3' => $this->attempt(fn () => $this->queries->q3($industry)),
            'q4' => $this->attempt(fn () => $this->queries->q4(10)),
            'q6' => $this->attempt(fn () => $this->queries->q6($skill, 10)),
            'q7' => $this->attempt(fn () => $this->queries->q7(10)),
        ]);
    }
}
