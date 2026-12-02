<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\RoleModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** User Management (FR-005, FR-007) - admin only (lihat filter di Routes) */
class UserController extends BaseController
{
    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $m = model(UserModel::class)->withRole();
        if ($q !== '') {
            $m->groupStart()->like('users.name', $q)->orLike('users.email', $q)->groupEnd();
        }
        // Filter role & status (PRD 9.3: tabel, pencarian, filter)
        $role   = (string) $this->request->getGet('role');
        $status = (string) $this->request->getGet('status');
        if (in_array($role, ['admin', 'organizer', 'officer', 'customer'], true)) {
            $m->where('roles.role_name', $role);
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $m->where('users.status', $status);
        }

        return view('admin/users/index', ['title' => 'Kelola Pengguna', 'users' => $m->orderBy('users.id')->findAll(), 'q' => $q, 'role' => $role, 'status' => $status]);
    }

    public function new()
    {
        return view('admin/users/form', ['title' => 'Tambah Pengguna', 'user' => null, 'roles' => model(RoleModel::class)->findAll()]);
    }

    public function create()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role_id'  => 'required|is_not_unique[roles.id]',
            'phone'    => 'permit_empty|max_length[20]',
            'password' => 'required|min_length[8]|max_length[72]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $v  = $this->validator->getValidated();
        $id = model(UserModel::class)->insert([
            'name' => $v['name'], 'email' => $v['email'], 'role_id' => (int) $v['role_id'], 'phone' => $v['phone'] ?? null,
            'password' => password_hash($v['password'], PASSWORD_DEFAULT), 'status' => 'active',
        ]);
        model(ActivityLogModel::class)->log('user.create', "User #{$id} {$v['email']}");

        return redirect()->to('/admin/users')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = model(UserModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('admin/users/form', ['title' => 'Edit Pengguna', 'user' => $user, 'roles' => model(RoleModel::class)->findAll()]);
    }

    public function update(int $id)
    {
        model(UserModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role_id'  => 'required|is_not_unique[roles.id]',
            'phone'    => 'permit_empty|max_length[20]',
            'password' => 'permit_empty|min_length[8]|max_length[72]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $v    = $this->validator->getValidated();
        $data = ['name' => $v['name'], 'email' => $v['email'], 'role_id' => (int) $v['role_id'], 'phone' => $v['phone'] ?? null];
        if (! empty($v['password'])) {
            $data['password'] = password_hash($v['password'], PASSWORD_DEFAULT);
        }
        model(UserModel::class)->update($id, $data);
        model(ActivityLogModel::class)->log('user.update', "User #{$id}");

        return redirect()->to('/admin/users')->with('success', 'Pengguna diperbarui.');
    }

    public function toggle(int $id)
    {
        if ($id === $this->userId()) {
            return redirect()->back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }
        $user = model(UserModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $new  = $user['status'] === 'active' ? 'inactive' : 'active';
        model(UserModel::class)->update($id, ['status' => $new]);
        model(ActivityLogModel::class)->log('user.toggle', "User #{$id} -> {$new}");

        return redirect()->back()->with('success', "Status {$user['email']} sekarang {$new}.");
    }
}
