<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Services\Graph\GraphQueries;
use App\Services\Graph\Neo4jClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, Neo4jClient $neo, GraphQueries $graph): View
    {
        $profile = $request->user()->seekerProfile()->firstOrCreate([])->load(['skills', 'city', 'education']);

        $counts = $profile->applications()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $stats = [
            'total'     => $counts->sum(),
            'process'   => ($counts['dikirim'] ?? 0) + ($counts['diproses'] ?? 0),
            'interview' => $counts['wawancara'] ?? 0,
            'accepted'  => $counts['diterima'] ?? 0,
            'saved'     => $request->user()->savedJobs()->count(),
        ];

        $recent = $profile->applications()->with('jobPosting.company')->latest('applied_at')->take(5)->get();
        $upcoming = $profile->applications()->with('jobPosting.company')->where('status', 'wawancara')
            ->where('interview_at', '>=', now())->orderBy('interview_at')->get();

        // Modul B: 3 rekomendasi teratas + skill gap singkat (dari rekomendasi pertama)
        $recommendations = null;
        $graphError = null;
        if ($profile->skills->isEmpty()) {
            $graphError = 'Tambahkan skill di profil untuk melihat rekomendasi lowongan.';
        } elseif (! $neo->available()) {
            $graphError = 'Layanan rekomendasi tidak tersedia.';
        } else {
            try {
                $appliedIds = $profile->applications()->pluck('job_posting_id')->all();
                $recommendations = collect($graph->q1($profile->id, 10)['rows'])->reject(fn ($r) => in_array($r['id'], $appliedIds))->take(3)->values();
            } catch (\Throwable $e) {
                $graphError = 'Layanan rekomendasi tidak tersedia.';
            }
        }

        return view('seeker.dashboard', compact('profile', 'stats', 'recent', 'upcoming', 'recommendations', 'graphError'));
    }
}
