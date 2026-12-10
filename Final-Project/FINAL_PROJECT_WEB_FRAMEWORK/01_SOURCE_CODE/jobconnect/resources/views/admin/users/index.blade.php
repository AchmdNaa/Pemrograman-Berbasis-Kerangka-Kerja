@extends('layouts.panel')
@section('title', 'Kelola Pengguna')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link {{ ! $role ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Semua <span class="badge bg-light text-dark">{{ $roleCounts->sum() }}</span></a></li>
        @foreach (\App\Models\User::ROLES as $k => $v)
            <li class="nav-item"><a class="nav-link {{ $role === $k ? 'active' : '' }}" href="{{ route('admin.users.index', ['role' => $k]) }}">{{ $v }} <span class="badge bg-light text-dark">{{ $roleCounts[$k] ?? 0 }}</span></a></li>
        @endforeach
    </ul>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2 filter">@if($role)<input type="hidden" name="role" value="{{ $role }}">@endif<input class="form-control" name="q" value="{{ $q }}" placeholder="Nama / email" aria-label="Cari"><button class="btn btn-outline-primary"><i class="bi bi-search"></i></button></form>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary text-nowrap"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Peran</th><th>No. HP</th><th>Terdaftar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td><div class="d-flex gap-2 align-items-center"><span class="avatar">{{ mb_substr($u->name, 0, 1) }}</span><div><div class="fw-semibold">{{ $u->name }}</div><div class="small text-muted">{{ $u->email }}@if($u->company) · {{ $u->company->name }}@endif</div></div></div></td>
                    <td><span class="badge {{ ['admin' => 'text-bg-dark', 'company' => 'bg-primary-soft', 'seeker' => 'text-bg-light border'][$u->role] }}">{{ $u->roleLabel() }}</span></td>
                    <td class="small">{{ $u->phone ?? '-' }}</td>
                    <td class="small text-nowrap">{{ tgl($u->created_at) }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')
                            <button class="btn btn-sm border-0 p-0" title="Klik untuk mengubah" @disabled($u->id === auth()->id())>{!! $u->is_active ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' !!}</button>
                        </form>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" data-confirm="Hapus pengguna {{ $u->name }}? Semua data terkait ikut terhapus.">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.empty', ['icon' => 'people', 'title' => 'Pengguna tidak ditemukan'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
