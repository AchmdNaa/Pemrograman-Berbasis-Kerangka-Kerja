<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role');
        $q = $request->string('q')->limit(100)->toString();

        return view('admin.users.index', [
            'role' => $role, 'q' => $q,
            'roleCounts' => User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role'),
            'users' => User::query()
                ->when(array_key_exists((string) $role, User::ROLES), fn ($w) => $w->where('role', $role))
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
                ->with('company')->latest('id')->paginate(12)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => 'seeker', 'is_active' => true])]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($data) {
            $user = User::create($data);
            if ($user->isCompany()) {
                $user->company()->create(['name' => $data['company_name'], 'slug' => Str::slug($data['company_name']) . '-' . Str::lower(Str::random(4))]);
            } elseif ($user->isSeeker()) {
                $user->seekerProfile()->create([]);
            }
        });

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        if ($user->id === $request->user()->id && ! $data['is_active']) {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        unset($data['role'], $data['company_name']); // peran tidak diubah setelah akun dibuat
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        if ($user->isCompany() && $user->company?->applications()->exists()) {
            return back()->with('error', 'Perusahaan ini sudah memiliki data lamaran. Nonaktifkan akun sebagai gantinya.');
        }
        // Hapus node Neo4j terkait sebelum baris MySQL terhapus (cascade tidak memicu observer)
        if ($user->seekerProfile) {
            $user->seekerProfile->delete();
        }
        if ($user->company) {
            $user->company->delete();
        }
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "Akun {$user->name} " . ($user->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }
}
