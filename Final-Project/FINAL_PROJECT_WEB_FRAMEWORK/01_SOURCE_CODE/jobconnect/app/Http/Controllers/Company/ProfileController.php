<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyProfileRequest;
use App\Models\City;
use App\Models\Industry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('company.profile', [
            'company' => $request->user()->company,
            'industries' => Industry::orderBy('name')->pluck('name', 'id'),
            'cities' => City::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(CompanyProfileRequest $request): RedirectResponse
    {
        $company = $request->user()->company;
        $data = $request->safe()->except(['logo', 'remove_logo']);

        if (($request->boolean('remove_logo') || $request->hasFile('logo')) && $company->logo) {
            Storage::disk('public')->delete($company->logo);
            $data['logo'] = null;
        }
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }
        $company->update($data);

        return back()->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}
