<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-1">Data Pembayaran</h3>
<p class="text-muted small">Pembayaran via gateway terverifikasi otomatis lewat webhook. Metode <em>Konfirmasi Manual</em> perlu diverifikasi di sini.</p>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 small datatable">
    <thead><tr><th>Referensi</th><th>Booking</th><th>Event</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Dibayar</th><th>Verifikasi</th></tr></thead>
    <tbody>
    <?php foreach ($payments as $p): ?>
        <tr><td><?= esc($p['payment_reference']) ?></td><td><?= esc($p['booking_code']) ?></td><td><?= esc($p['event_name']) ?></td>
            <td><?= esc($p['payment_method']) ?></td><td><?= rupiah($p['amount']) ?></td><td><?= status_badge($p['payment_status']) ?></td><td><?= esc($p['paid_at']) ?></td>
            <td class="text-nowrap"><?php if ($p['payment_method'] === 'manual' && $p['payment_status'] === 'Pending'): ?>
                <form action="<?= site_url('admin/payments/' . $p['id'] . '/verify') ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button name="action" value="approve" class="btn btn-sm btn-success">Terima</button>
                    <button name="action" value="reject" class="btn btn-sm btn-outline-danger">Tolak</button>
                </form>
            <?php else: ?><span class="text-muted">-</span><?php endif ?></td></tr>
    <?php endforeach ?>
    
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
