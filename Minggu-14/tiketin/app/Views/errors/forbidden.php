<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="text-center py-5">
    <h1 class="display-4">403</h1>
    <p>Anda tidak punya akses ke halaman ini.</p>
    <a href="<?= site_url('dashboard') ?>" class="btn btn-tk">Kembali ke dashboard</a>
</div>
<?= $this->endSection() ?>
