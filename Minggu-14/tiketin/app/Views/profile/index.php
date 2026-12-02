<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Profil Saya</h3>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card mb-4"><div class="card-body">
            <h5>Data Akun</h5>
            <form action="<?= site_url('profile') ?>" method="post">
                <?= csrf_field() ?>
                <label class="form-label">Nama</label>
                <input name="name" class="form-control mb-2" value="<?= esc(old('name', $user['name'])) ?>" required>
                <label class="form-label">Email</label>
                <input class="form-control mb-2" value="<?= esc($user['email']) ?>" disabled>
                <label class="form-label">No. HP</label>
                <input name="phone" class="form-control mb-2" value="<?= esc(old('phone', $user['phone'])) ?>">
                <p class="small text-muted">Role: <?= esc($user['role_name']) ?> &middot; Terdaftar <?= esc($user['created_at']) ?></p>
                <button class="btn btn-tk">Simpan</button>
            </form>
        </div></div>
        <div class="card"><div class="card-body">
            <h5>Ubah Password</h5>
            <form action="<?= site_url('profile/password') ?>" method="post">
                <?= csrf_field() ?>
                <input name="current_password" type="password" class="form-control mb-2" placeholder="Password lama" required>
                <input name="password" type="password" class="form-control mb-2" placeholder="Password baru (min. 8 karakter)" required minlength="8">
                <input name="password_confirm" type="password" class="form-control mb-3" placeholder="Ulangi password baru" required>
                <button class="btn btn-outline-primary">Ganti password</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-6"><div class="card"><div class="card-body">
        <h5>Riwayat Aktivitas</h5>
        <table class="table table-sm small">
            <thead><tr><th>Waktu</th><th>Aktivitas</th><th>Keterangan</th><th>IP</th></tr></thead>
            <?php foreach ($activities as $a): ?>
                <tr><td><?= esc($a['created_at']) ?></td><td><code><?= esc($a['activity']) ?></code></td><td><?= esc($a['description']) ?></td><td><?= esc($a['ip_address']) ?></td></tr>
            <?php endforeach ?>
            <?php if (! $activities): ?><tr><td colspan="4" class="text-muted">Belum ada aktivitas.</td></tr><?php endif ?>
        </table>
    </div></div></div>
</div>
<?= $this->endSection() ?>
