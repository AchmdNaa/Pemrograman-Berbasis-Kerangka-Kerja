<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="hero p-5 mb-4">
    <h1 class="fw-bold">Temukan Event Favoritmu</h1>
    <p class="lead">Seminar, konser, festival, sampai kegiatan komunitas. Pesan tiket, bayar, dan dapat e-ticket dalam hitungan menit.</p>
    <form action="<?= site_url('events') ?>" method="get" class="row g-2 mt-3">
        <div class="col-md-6"><input name="q" class="form-control form-control-lg" placeholder="Cari nama event atau lokasi..."></div>
        <div class="col-md-3">
            <select name="category" class="form-select form-select-lg">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $c): ?><option value="<?= esc($c['id']) ?>"><?= esc($c['category_name']) ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-warning btn-lg w-100">Cari</button></div>
    </form>
</div>
<h4 class="mb-3">Event Terdekat</h4>
<div class="row">
    <?php foreach ($events as $event): ?><?= view('partials/event_card', ['event' => $event]) ?><?php endforeach ?>
    <?php if (! $events): ?><p class="text-muted">Belum ada event.</p><?php endif ?>
</div>
<?= $this->endSection() ?>
