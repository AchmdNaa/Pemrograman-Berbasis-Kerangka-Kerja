<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h3>Kelola Pengguna</h3>
    <a href="<?= site_url('admin/users/new') ?>" class="btn btn-tk"><i class="bi bi-plus"></i> Tambah</a>
</div>
<form class="mb-3 row g-2" method="get">
    <div class="col-md-5"><input name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama/email"></div>
    <div class="col-md-3"><select name="role" class="form-select"><option value="">Semua role</option>
        <?php foreach (['admin', 'organizer', 'officer', 'customer'] as $r): ?><option value="<?= $r ?>" <?= $role === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option><?php endforeach ?>
    </select></div>
    <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
    </select></div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle datatable">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td><?= esc($u['role_name']) ?></td><td><?= status_badge($u['status']) ?></td>
            <td class="text-end">
                <a href="<?= site_url("admin/users/{$u['id']}/edit") ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form action="<?= site_url("admin/users/{$u['id']}/toggle") ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-<?= $u['status'] === 'active' ? 'danger' : 'success' ?>"><?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
