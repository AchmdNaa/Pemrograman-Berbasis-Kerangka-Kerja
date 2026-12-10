<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Reset password (A1) memakai Password Broker bawaan Laravel (token di tabel password_reset_tokens). */
class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('auth.forgot-password');
    }

    public function email(ForgotPasswordRequest $request): RedirectResponse
    {
        $devLink = null;
        Password::sendResetLink($request->only('email'), function (User $user, string $token) use (&$devLink) {
            $user->sendPasswordResetNotification($token);
            // Mode pengembangan tanpa server email: tampilkan tautan agar bisa didemokan
            if (app()->isLocal() && config('mail.default') === 'log') {
                $devLink = route('password.reset', ['token' => $token, 'email' => $user->email]);
            }
        });

        // Pesan selalu sama agar tidak membocorkan email mana yang terdaftar
        return back()->with('success', 'Jika email terdaftar, tautan reset password telah dikirim. Tautan berlaku 60 menit.')
            ->with('dev_reset_link', $devLink);
    }

    public function reset(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.')
            : back()->withInput($request->only('email'))->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
    }
}
