<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Data Pembayaran</h3>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 small">
    <thead><tr><th>Referensi</th><th>Booking</th><th>Event</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Dibayar</th></tr></thead>
    <tbody>
    <?php foreach ($payments as $p): ?>
        <tr><td><?= esc($p['payment_reference']) ?></td><td><?= esc($p['booking_code']) ?></td><td><?= esc($p['event_name']) ?></td>
            <td><?= esc($p['payment_method']) ?></td><td><?= rupiah($p['amount']) ?></td><td><?= status_badge($p['payment_status']) ?></td><td><?= esc($p['paid_at']) ?></td></tr>
    <?php endforeach ?>
    <?php if (! $payments): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr><?php endif ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
