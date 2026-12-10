<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Pengaturan akun (nama, email, HP, ganti password) untuk semua peran. */
class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(AccountRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $user->fill([
            'name' => $data['name'], 'email' => Str::lower($data['email']), 'phone' => $data['phone'] ?? null,
        ]);
        if (! empty($data['password'])) {
            $user->password = $data['password']; // otomatis di-hash oleh cast 'hashed'
        }
        $user->save();

        return back()->with('success', 'Akun berhasil diperbarui.');
    }
}
