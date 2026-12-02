<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body p-4">
    <h4 class="mb-1">Lupa Password</h4>
    <p class="text-muted small">Masukkan email akun Anda. Kami kirim link untuk membuat password baru.</p>
    <form action="<?= site_url('forgot-password') ?>" method="post">
        <?= csrf_field() ?>
        <input name="email" type="email" class="form-control mb-3" placeholder="Email" value="<?= esc(old('email')) ?>" required autofocus>
        <button class="btn btn-tk w-100">Kirim link reset</button>
    </form>
    <?php if ($link = session()->getFlashdata('dev_link')): ?>
        <div class="alert alert-warning small mt-3 mb-0">
            <strong>Mode development:</strong> SMTP belum dikonfigurasi, jadi link ditampilkan di sini:<br>
            <a href="<?= esc($link, 'attr') ?>"><?= esc($link) ?></a>
        </div>
    <?php endif ?>
    <p class="mt-3 mb-0 small"><a href="<?= site_url('login') ?>">Kembali ke login</a></p>
</div></div></div></div>
<?= $this->endSection() ?>
