<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $icons = ['Seminar & Workshop' => 'easel', 'Konser & Pertunjukan' => 'music-note-beamed', 'Kegiatan Pendidikan' => 'mortarboard', 'Festival & Pameran' => 'balloon', 'Kegiatan Komunitas' => 'people']; ?>

<section class="hero p-5 mb-5">
    <h1 class="fw-bold">Temukan Event Favoritmu</h1>
    <p class="lead mb-4">Seminar, konser, festival, sampai kegiatan komunitas. Pesan tiket, bayar, dan dapat e-ticket dalam hitungan menit.</p>
    <form action="<?= site_url('events') ?>" method="get" class="row g-2">
        <div class="col-md-6"><input name="q" class="form-control form-control-lg" placeholder="Cari nama event atau lokasi..."></div>
        <div class="col-md-3">
            <select name="category" class="form-select form-select-lg">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $c): ?><option value="<?= esc($c['id']) ?>"><?= esc($c['category_name']) ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-warning btn-lg w-100"><i class="bi bi-search"></i> Cari Event</button></div>
    </form>
</section>

<section class="mb-5">
    <h4 class="mb-3">Kategori</h4>
    <div class="row g-3">
        <?php foreach ($categories as $c): ?>
            <div class="col-6 col-md">
                <a href="<?= site_url('events?category=' . $c['id']) ?>" class="card h-100 text-center text-decoration-none p-3 category-card">
                    <i class="bi bi-<?= $icons[$c['category_name']] ?? 'tag' ?> fs-2 text-primary"></i>
                    <div class="fw-semibold mt-2 text-dark"><?= esc($c['category_name']) ?></div>
                    <small class="text-muted"><?= esc($c['total_events']) ?> event</small>
                </a>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="mb-0"><i class="bi bi-fire text-accent"></i> Event Populer</h4>
        <a href="<?= site_url('events') ?>" class="small">Lihat semua</a>
    </div>
    <div class="row">
        <?php foreach ($popular as $event): ?><?= view('partials/event_card', ['event' => $event, 'col' => 'col-md-3']) ?><?php endforeach ?>
        <?php if (! $popular): ?><p class="text-muted">Belum ada event.</p><?php endif ?>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="mb-0"><i class="bi bi-stars text-accent"></i> Event Terbaru</h4>
        <a href="<?= site_url('events') ?>" class="small">Lihat semua</a>
    </div>
    <div class="row">
        <?php foreach ($latest as $event): ?><?= view('partials/event_card', ['event' => $event, 'col' => 'col-md-3']) ?><?php endforeach ?>
        <?php if (! $latest): ?><p class="text-muted">Belum ada event.</p><?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>
