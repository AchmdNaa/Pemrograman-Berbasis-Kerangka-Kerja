@php($u = auth()->user())
<div class="dropdown">
    <button class="btn btn-light d-flex align-items-center gap-2 rounded-pill ps-1 pe-3" data-bs-toggle="dropdown">
        <span class="avatar" style="width:32px;height:32px">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
        <span class="d-none d-md-inline small fw-semibold">{{ \Illuminate\Support\Str::limit($u->name, 18) }}</span>
        <i class="bi bi-chevron-down small"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow">
        <li class="px-3 py-2 small"><div class="fw-semibold">{{ $u->name }}</div><div class="text-muted">{{ $u->email }}</div><span class="badge bg-primary-soft mt-1">{{ $u->roleLabel() }}</span></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li><a class="dropdown-item" href="{{ route('account.edit') }}"><i class="bi bi-gear me-2"></i>Pengaturan Akun</a></li>
        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Halaman Publik</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></form></li>
    </ul>
</div>
