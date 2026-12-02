<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body p-4">
    <h4 class="mb-3">Registrasi Customer</h4>
    <form action="<?= site_url('auth/register') ?>" method="post">
        <?= csrf_field() ?>
        <input name="name" class="form-control mb-2" placeholder="Nama lengkap" value="<?= esc(old('name')) ?>" required>
        <input name="email" type="email" class="form-control mb-2" placeholder="Email" value="<?= esc(old('email')) ?>" required>
        <input name="phone" class="form-control mb-2" placeholder="No. HP (opsional)" value="<?= esc(old('phone')) ?>">
        <input name="password" type="password" class="form-control mb-2" placeholder="Password (min. 8 karakter)" required minlength="8">
        <input name="password_confirm" type="password" class="form-control mb-3" placeholder="Ulangi password" required>
        <button class="btn btn-tk w-100">Daftar</button>
    </form>
</div></div></div></div>
<?= $this->endSection() ?>
