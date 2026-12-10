<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** A4: verifikasi perusahaan oleh admin. */
class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q = $request->string('q')->limit(100)->toString();

        return view('admin.companies.index', [
            'status' => $status, 'q' => $q,
            'companies' => Company::with(['user', 'industry', 'city'])->withCount(['jobPostings', 'applications'])
                ->when($status === 'verified', fn ($w) => $w->where('verified', true))
                ->when($status === 'pending', fn ($w) => $w->where('verified', false))
                ->when($q, fn ($w) => $w->where('name', 'like', "%{$q}%"))
                ->orderBy('verified')->orderBy('name')->paginate(12)->withQueryString(),
        ]);
    }

    public function show(Company $company): View
    {
        return view('admin.companies.show', [
            'company' => $company->load('user', 'industry', 'city'),
            'vacancies' => $company->jobPostings()->withCount('applications')->latest()->get(),
        ]);
    }

    public function verify(Company $company): RedirectResponse
    {
        $verify = ! $company->verified;
        $company->update(['verified' => $verify, 'verified_at' => $verify ? now() : null]);
        if (! $verify) {
            // Cabut verifikasi: lowongan yang sedang dibuka otomatis ditutup
            $company->jobPostings()->where('status', 'open')->get()->each->update(['status' => 'closed']);
        }

        UserNotification::send($company->user_id, $verify ? 'Perusahaan terverifikasi' : 'Verifikasi dicabut',
            $verify ? 'Selamat! Perusahaan Anda telah diverifikasi. Sekarang Anda dapat membuka lowongan.'
                    : 'Verifikasi perusahaan Anda dicabut oleh admin. Lowongan yang dibuka telah ditutup.',
            route('company.dashboard', [], false), $verify ? 'success' : 'danger');

        return back()->with('success', "{$company->name} " . ($verify ? 'berhasil diverifikasi.' : 'dibatalkan verifikasinya.'));
    }
}
