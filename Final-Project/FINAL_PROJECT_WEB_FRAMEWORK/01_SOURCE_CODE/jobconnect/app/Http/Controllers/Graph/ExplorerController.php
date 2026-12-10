<?php

namespace App\Http\Controllers\Graph;

use App\Models\Company;
use App\Models\JobCategory;
use App\Models\SeekerProfile;
use App\Services\Graph\GraphQueries;
use App\Services\Graph\GraphSyncService;
use App\Services\Graph\GraphUnavailableException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** B10 — Graph explorer: subgraf + kueri Cypher-nya. Juga tombol sinkron penuh untuk admin. */
class ExplorerController extends GraphController
{
    public function index(Request $request): View
    {
        $presets = GraphQueries::explorerPresets();
        $preset = array_key_exists((string) $request->query('preset'), $presets) ? $request->query('preset') : 'pekerjaan';
        $options = match ($presets[$preset]['param']) {
            'talenta' => SeekerProfile::join('users', 'users.id', '=', 'seeker_profiles.user_id')->orderBy('users.name')->pluck('users.name', 'seeker_profiles.id'),
            'pekerjaan' => JobCategory::orderBy('name')->pluck('name', 'id'),
            'perusahaan' => Company::orderBy('name')->pluck('name', 'id'),
            default => collect(),
        };
        $id = $options->has($request->integer('id')) ? $request->integer('id') : $options->keys()->first();

        $stats = $this->attempt(fn () => app(GraphSyncService::class)->stats());

        return view('graph.explorer', [
            'presets' => $presets, 'preset' => $preset, 'options' => $options, 'id' => $id, 'stats' => $stats['result'],
        ] + $this->attempt(fn () => $this->queries->explore($preset, $id)));
    }

    public function sync(GraphSyncService $sync): RedirectResponse
    {
        $this->neo->forgetStatus();
        try {
            $stats = $sync->fullSync();
        } catch (GraphUnavailableException $e) {
            return back()->with('error', 'Neo4j tidak dapat dihubungi. Jalankan Neo4j lalu coba lagi.');
        }

        return back()->with('success', "Sinkronisasi selesai: {$stats['nodes']} node dan {$stats['relationships']} relasi.");
    }
}
