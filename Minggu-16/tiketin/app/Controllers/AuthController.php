<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\UserModel;

/** FR-001 .. FR-003 */
class AuthController extends BaseController
{
    public function login()
    {
        if (session('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function processLogin()
    {
        // Rate limit: maks 5 percobaan login / menit per IP -> perlambat brute force
        $throttler = service('throttler');
        if ($throttler->check('login-' . md5($this->request->getIPAddress()), 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Coba lagi sebentar.');
        }

        if (! $this->validate(['email' => 'required|valid_email', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = model(UserModel::class)->findWithRole((string) $this->request->getPost('email'));

        // password_verify -> bandingkan dengan hash. Pesan error dibuat SAMA untuk email salah
        // maupun password salah supaya attacker tidak bisa enumerasi email terdaftar.
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            model(ActivityLogModel::class)->log('auth.failed', 'Login gagal: ' . $this->request->getPost('email'), null);

            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }

        // Rehash otomatis kalau algoritma default PHP berubah
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            model(UserModel::class)->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        }

        // Ganti session ID setelah login -> cegah session fixation
        session()->regenerate(true);
        session()->set([
            'user_id'   => (int) $user['id'],
            'user_name' => $user['name'],
            'role'      => $user['role_name'],
        ]);
        model(ActivityLogModel::class)->log('auth.login', 'Login berhasil', (int) $user['id']);

        return redirect()->to('/dashboard');
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Registrasi']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated();
        // role_id SELALU customer (4). Jangan pernah ambil role dari input form!
        $id = model(UserModel::class)->insert([
            'role_id'  => 4,
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'status'   => 'active',
        ]);
        model(ActivityLogModel::class)->log('auth.register', 'Registrasi akun baru', (int) $id);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda sudah logout.');
    }

    /** Arahkan ke dashboard sesuai role */
    public function home()
    {
        return redirect()->to(match ($this->role()) {
            'admin', 'organizer' => '/admin/dashboard',
            'officer'            => '/officer/checkin',
            default              => '/customer/dashboard',
        });
    }
}
