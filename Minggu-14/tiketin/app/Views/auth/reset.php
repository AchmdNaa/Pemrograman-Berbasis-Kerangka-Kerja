<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body p-4">
    <h4 class="mb-3">Buat Password Baru</h4>
    <form action="<?= site_url('reset-password') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= esc($token) ?>">
        <input name="password" type="password" class="form-control mb-2" placeholder="Password baru (min. 8 karakter)" required minlength="8">
        <input name="password_confirm" type="password" class="form-control mb-3" placeholder="Ulangi password baru" required>
        <button class="btn btn-tk w-100">Simpan password</button>
    </form>
</div></div></div></div>
<?= $this->endSection() ?>
