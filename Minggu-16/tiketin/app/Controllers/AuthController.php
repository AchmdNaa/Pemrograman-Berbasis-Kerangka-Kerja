<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\UserModel;
use App\Services\MailService;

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

    // ------------------------------------------------------------------
    // FR-004 Lupa & reset password
    // ------------------------------------------------------------------

    public function forgotPassword()
    {
        return view('auth/forgot', ['title' => 'Lupa Password']);
    }

    public function sendResetLink()
    {
        $throttler = service('throttler');
        if ($throttler->check('forgot-' . md5($this->request->getIPAddress()), 3, MINUTE) === false) {
            return redirect()->back()->with('error', 'Terlalu banyak permintaan. Coba lagi sebentar.');
        }
        if (! $this->validate(['email' => 'required|valid_email'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = model(UserModel::class)->where(['email' => $this->request->getPost('email'), 'status' => 'active'])->first();
        $devLink = null;
        if ($user) {
            $token = bin2hex(random_bytes(32)); // token asli hanya dikirim ke email
            model(UserModel::class)->update($user['id'], [
                'reset_token_hash' => hash('sha256', $token), // yang disimpan cuma hash-nya
                'reset_expires_at' => date('Y-m-d H:i:s', strtotime('+30 minutes')),
            ]);
            $url = site_url('reset-password/' . $token);
            $sent = (new MailService())->sendResetLink($user['email'], $user['name'], $url);
            model(ActivityLogModel::class)->log('auth.reset_request', 'Minta reset password', (int) $user['id']);
            // Khusus development tanpa SMTP: tampilkan link supaya fitur bisa dites
            if (! $sent && ENVIRONMENT === 'development') {
                $devLink = $url;
            }
        }

        // Pesan SAMA baik email terdaftar atau tidak -> cegah enumerasi akun
        return redirect()->back()
            ->with('success', 'Kalau email tersebut terdaftar, link reset password sudah dikirim. Cek inbox/spam Anda.')
            ->with('dev_link', $devLink);
    }

    private function userByToken(string $token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }

        return model(UserModel::class)
            ->where('reset_token_hash', hash('sha256', $token))
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();
    }

    public function resetPassword(string $token)
    {
        if (! $this->userByToken($token)) {
            return redirect()->to('/forgot-password')->with('error', 'Link reset tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth/reset', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function processReset()
    {
        $rules = [
            'token'            => 'required|exact_length[64]|alpha_numeric',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $user = $this->userByToken((string) $this->request->getPost('token'));
        if (! $user) {
            return redirect()->to('/forgot-password')->with('error', 'Link reset tidak valid atau sudah kedaluwarsa.');
        }

        // Token sekali pakai: langsung dihapus setelah dipakai
        model(UserModel::class)->update($user['id'], [
            'password'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token_hash' => null,
            'reset_expires_at' => null,
        ]);
        model(ActivityLogModel::class)->log('auth.reset_done', 'Password direset', (int) $user['id']);

        return redirect()->to('/login')->with('success', 'Password berhasil diganti. Silakan login.');
    }
}
