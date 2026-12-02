<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3>Halo, <?= esc(session('user_name')) ?> 👋</h3>
<div class="row my-3">
    <div class="col-md-4"><div class="card p-3"><small class="text-muted">Tiket aktif</small><h3><?= $valid ?></h3></div></div>
    <div class="col-md-8 d-flex align-items-center"><a href="<?= site_url('events') ?>" class="btn btn-tk">Cari event</a></div>
</div>
<div class="row g-3">
    <div class="col-md-6"><div class="card"><div class="card-body">
        <h5>Pesanan terbaru</h5>
        <?php foreach ($bookings as $b): ?>
            <div class="d-flex justify-content-between border-bottom py-2">
                <a href="<?= site_url('customer/bookings/' . esc($b['booking_code'], 'url')) ?>"><?= esc($b['booking_code']) ?></a>
                <span><?= esc($b['event_name']) ?> <?= status_badge($b['status']) ?></span>
            </div>
        <?php endforeach ?>
        <?php if (! $bookings): ?><p class="text-muted">Belum ada pesanan.</p><?php endif ?>
    </div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">
        <h5>Tiket saya</h5>
        <?php foreach ($tickets as $t): ?>
            <div class="d-flex justify-content-between border-bottom py-2">
                <a href="<?= site_url('customer/tickets/' . esc($t['ticket_code'], 'url')) ?>"><?= esc($t['ticket_code']) ?></a>
                <span><?= esc($t['event_name']) ?> <?= status_badge($t['status']) ?></span>
            </div>
        <?php endforeach ?>
        <?php if (! $tickets): ?><p class="text-muted">Belum ada tiket.</p><?php endif ?>
    </div></div></div>
</div>
<?= $this->endSection() ?>
