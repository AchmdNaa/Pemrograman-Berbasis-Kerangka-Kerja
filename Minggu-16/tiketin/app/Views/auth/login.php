<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body p-4">
    <h4 class="mb-3">Login</h4>
    <form action="<?= site_url('auth/login') ?>" method="post">
        <?= csrf_field() ?>
        <input name="email" type="email" class="form-control mb-2" placeholder="Email" value="<?= esc(old('email')) ?>" required autofocus>
        <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-tk w-100">Masuk</button>
    </form>
    <p class="mt-3 mb-0 small d-flex justify-content-between"><span>Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></span><a href="<?= site_url('forgot-password') ?>">Lupa password?</a></p>
    <?php if (ENVIRONMENT === 'development'): ?>
        <hr><small class="text-muted">Akun demo (password <code>password123</code>): admin@ / organizer@ / officer@ / customer@tiketin.test</small>
    <?php endif ?>
</div></div></div></div>
<?= $this->endSection() ?>
