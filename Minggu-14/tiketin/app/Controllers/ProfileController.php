<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\UserModel;

/** Halaman Profile (PRD 9.2): data akun, ubah password, riwayat aktivitas */
class ProfileController extends BaseController
{
    public function index()
    {
        return view('profile/index', [
            'title'      => 'Profil Saya',
            'user'       => model(UserModel::class)->withRole()->where('users.id', $this->userId())->first(),
            'activities' => model(ActivityLogModel::class)->where('user_id', $this->userId())->orderBy('id', 'DESC')->findAll(20),
        ]);
    }

    public function update()
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'phone' => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $v = $this->validator->getValidated();
        // Email & role sengaja TIDAK bisa diubah dari sini
        model(UserModel::class)->update($this->userId(), ['name' => $v['name'], 'phone' => $v['phone'] ?? null]);
        session()->set('user_name', $v['name']);
        model(ActivityLogModel::class)->log('profile.update', 'Ubah data profil');

        return redirect()->to('/profile')->with('success', 'Profil diperbarui.');
    }

    public function password()
    {
        $rules = [
            'current_password' => 'required',
            'password'         => 'required|min_length[8]|max_length[72]|differs[current_password]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $user = model(UserModel::class)->find($this->userId());
        // Wajib password lama: kalau sesi dibajak, penyerang tetap tidak bisa ganti password
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }
        model(UserModel::class)->update($this->userId(), ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        session()->regenerate(true);
        model(ActivityLogModel::class)->log('profile.password', 'Ganti password');

        return redirect()->to('/profile')->with('success', 'Password berhasil diganti.');
    }
}
