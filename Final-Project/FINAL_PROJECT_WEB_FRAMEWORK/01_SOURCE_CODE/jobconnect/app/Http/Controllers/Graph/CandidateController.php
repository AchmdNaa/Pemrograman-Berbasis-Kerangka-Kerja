<?php

namespace App\Http\Controllers\Graph;

use App\Models\JobPosting;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Rekomendasi kandidat untuk perusahaan: kebalikan Q1. Untuk satu lowongan, talenta diurutkan dari
 * skor kecocokan skill tertinggi (rumus sama dengan Q1), termasuk yang belum melamar.
 * Hanya nama, kota, pengalaman, dan skill yang ditampilkan — kontak talenta tidak dibuka.
 */
class CandidateController extends GraphController
{
    public function index(JobPosting $posting): View
    {
        Gate::authorize('manage', $posting);

        return view('graph.candidates', ['vacancy' => $posting->load('skills')]
            + $this->attempt(fn () => $this->queries->candidates($posting->id, 15)));
    }
}
