<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Tiket Saya</h3>
<div class="row">
<?php foreach ($tickets as $t): ?>
    <div class="col-md-6 mb-3"><div class="card"><div class="card-body d-flex justify-content-between">
        <div>
            <h5 class="mb-1"><?= esc($t['event_name']) ?></h5>
            <small class="text-muted"><?= esc($t['ticket_name']) ?> &middot; <?= esc($t['event_date']) ?> <?= esc(substr($t['start_time'], 0, 5)) ?></small><br>
            <code><?= esc($t['ticket_code']) ?></code> <?= status_badge($t['status']) ?>
        </div>
        <div class="text-end">
            <a href="<?= site_url('customer/tickets/' . esc($t['ticket_code'], 'url')) ?>" class="btn btn-sm btn-tk mb-1">QR Code</a><br>
            <a href="<?= site_url('customer/tickets/' . esc($t['ticket_code'], 'url') . '/pdf') ?>" class="btn btn-sm btn-outline-secondary">PDF</a>
        </div>
    </div></div></div>
<?php endforeach ?>
<?php if (! $tickets): ?><p class="text-muted">Belum ada tiket. Tiket terbit otomatis setelah pembayaran terverifikasi.</p><?php endif ?>
</div>
<?= $this->endSection() ?>
