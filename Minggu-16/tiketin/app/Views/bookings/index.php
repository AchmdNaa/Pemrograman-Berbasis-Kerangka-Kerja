<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Riwayat Pemesanan</h3>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>Kode</th><th>Event</th><th>Tanggal Pesan</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($bookings as $b): ?>
        <tr>
            <td><a href="<?= site_url('customer/bookings/' . esc($b['booking_code'], 'url')) ?>"><?= esc($b['booking_code']) ?></a></td>
            <td><?= esc($b['event_name']) ?></td>
            <td><?= esc($b['booking_date']) ?></td>
            <td><?= rupiah($b['total_amount']) ?></td>
            <td><?= status_badge($b['status']) ?></td>
        </tr>
    <?php endforeach ?>
    <?php if (! $bookings): ?><tr><td colspan="5" class="text-muted text-center">Belum ada pesanan.</td></tr><?php endif ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
