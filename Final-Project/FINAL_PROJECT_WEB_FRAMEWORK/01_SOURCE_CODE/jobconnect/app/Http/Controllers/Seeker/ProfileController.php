<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Http\Requests\SeekerProfileRequest;
use App\Http\Requests\SeekerSkillsRequest;
use App\Models\City;
use App\Models\Education;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('seeker.profile', [
            'profile'    => $request->user()->seekerProfile()->firstOrCreate([])->load('skills'),
            'cities'     => City::orderBy('name')->pluck('name', 'id'),
            'educations' => Education::orderBy('name')->pluck('name', 'id'),
            'skillGroups' => Skill::orderBy('name')->get()->groupBy('category'),
        ]);
    }

    public function update(SeekerProfileRequest $request): RedirectResponse
    {
        $profile = $request->user()->seekerProfile()->firstOrCreate([]);
        $data = $request->safe()->except('cv');

        if ($request->hasFile('cv')) {
            $old = $profile->cv_path;
            $data['cv_path'] = $request->file('cv')->store('cvs', 'local');   // nama acak, disk privat
            $data['cv_original_name'] = mb_substr(basename($request->file('cv')->getClientOriginalName()), 0, 200);
            // CV lama dihapus hanya jika tidak dipakai lamaran manapun
            if ($old && ! $profile->applications()->where('cv_path', $old)->exists()) {
                Storage::disk('local')->delete($old);
            }
        }

        $profile->update($data);

        return back()->with('success', 'Profil berhasil disimpan.');
    }

    /** US2: simpan skill + level 1–5; perubahan langsung disalin ke Neo4j lewat observer. */
    public function updateSkills(SeekerSkillsRequest $request): RedirectResponse
    {
        $profile = $request->user()->seekerProfile()->firstOrCreate([]);
        $sync = collect($request->validated()['skills'] ?? [])->mapWithKeys(fn ($r) => [$r['skill_id'] => ['level' => $r['level']]])->all();

        $profile->skills()->sync($sync);
        $profile->touch(); // memicu observer → MERGE ulang relasi MEMILIKI_SKILL di Neo4j

        return redirect(route('seeker.profile.edit') . '#skill')->with('success', count($sync) . ' skill berhasil disimpan.');
    }
}
