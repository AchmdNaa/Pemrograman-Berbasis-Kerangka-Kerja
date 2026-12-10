<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\City;
use App\Models\Company;
use App\Models\Industry;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        // Batasi 5 percobaan gagal per menit per kombinasi email + IP (mencegah brute force)
        $key = Str::lower($credentials['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->onlyInput('email')->withErrors([
                'email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.',
            ]);
        }

        // Auth::attempt membandingkan password dengan hash bcrypt; akun nonaktif tidak bisa masuk
        if (! Auth::attempt($credentials + ['is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($key);

            // Pesan dibuat umum agar tidak membocorkan email mana yang terdaftar
            return back()->onlyInput('email')->withErrors(['email' => 'Email atau password salah, atau akun dinonaktifkan.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate(); // cegah session fixation

        $user = $request->user();

        return redirect()->intended(route($user->homeRoute()))
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    public function showRegister(Request $request): View
    {
        return view('auth.register', [
            'role'       => $request->query('role') === 'company' ? 'company' : 'seeker',
            'industries' => Industry::orderBy('name')->pluck('name', 'id'),
            'cities'     => City::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isCompany = $data['role'] === 'company';

        $user = DB::transaction(function () use ($data, $isCompany) {
            $user = User::create([
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
                'password' => $data['password'], 'role' => $data['role'],
            ]);

            if ($isCompany) {
                $company = $user->company()->create([
                    'name' => $data['company_name'], 'industry_id' => $data['industry_id'], 'city_id' => $data['city_id'],
                    'slug' => $this->uniqueSlug($data['company_name']),
                ]);
                User::where('role', 'admin')->pluck('id')->each(fn ($id) => UserNotification::send(
                    $id, 'Perusahaan menunggu verifikasi', "{$company->name} baru mendaftar dan menunggu verifikasi.",
                    route('admin.companies.show', $company, false), 'warning'
                ));
            } else {
                $user->seekerProfile()->create([]);
            }

            UserNotification::send($user->id, 'Selamat datang di JobConnect!', $isCompany
                ? 'Lengkapi profil perusahaan Anda. Lowongan dapat dibuka setelah akun diverifikasi admin.'
                : 'Lengkapi profil, skill, dan CV agar rekomendasi lowongan lebih akurat.',
                route($isCompany ? 'company.profile.edit' : 'seeker.profile.edit', [], false), 'success');

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($isCompany ? 'company.profile.edit' : 'seeker.profile.edit')
            ->with('success', 'Registrasi berhasil! Silakan lengkapi profil Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'perusahaan';
        $slug = $base;
        $i = 2;
        while (Company::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
