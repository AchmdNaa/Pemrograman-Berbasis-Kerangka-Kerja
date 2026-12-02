<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Pengaturan Aplikasi</h3>
<div class="row g-4">
    <div class="col-lg-7"><div class="card"><div class="card-body">
        <form action="<?= site_url('admin/settings') ?>" method="post">
            <?= csrf_field() ?>
            <label class="form-label">Nama aplikasi</label>
            <input name="appName" class="form-control mb-2" value="<?= esc(old('appName', $values['appName'])) ?>" required>
            <label class="form-label">Email bantuan</label>
            <input name="supportEmail" type="email" class="form-control mb-2" value="<?= esc(old('supportEmail', $values['supportEmail'])) ?>" required>
            <label class="form-label">Rekening untuk konfirmasi manual</label>
            <input name="bankAccount" class="form-control mb-2" value="<?= esc(old('bankAccount', $values['bankAccount'])) ?>" required>
            <div class="row">
                <div class="col"><label class="form-label">Biaya admin (Rp)</label>
                    <input name="adminFee" type="number" min="0" class="form-control mb-2" value="<?= esc(old('adminFee', $values['adminFee'])) ?>" required></div>
                <div class="col"><label class="form-label">Batas bayar (menit)</label>
                    <input name="bookingTtlMinutes" type="number" min="5" max="1440" class="form-control mb-2" value="<?= esc(old('bookingTtlMinutes', $values['bookingTtlMinutes'])) ?>" required></div>
            </div>
            <button class="btn btn-tk mt-2">Simpan pengaturan</button>
        </form>
    </div></div></div>
    <div class="col-lg-5"><div class="card"><div class="card-body small">
        <h6>Profil admin</h6>
        <p>Data akun dan password admin diubah lewat <a href="<?= site_url('profile') ?>">halaman Profil</a>.</p>
        <h6>Kenapa secret tidak ada di sini?</h6>
        <p class="mb-0 text-muted">Password database dan secret webhook disimpan di file <code>.env</code> yang tidak masuk Git.
            Kalau disimpan di database dan bisa diubah dari web, akun admin yang dibobol bisa langsung mengambil alih verifikasi pembayaran.</p>
    </div></div></div>
</div>
<?= $this->endSection() ?>
