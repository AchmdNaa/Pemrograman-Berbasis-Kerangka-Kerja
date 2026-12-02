<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Data Booking</h3>
<div class="mb-3">
    <?php foreach (['' => 'Semua', 'Pending' => 'Pending', 'Paid' => 'Paid', 'Expired' => 'Expired', 'Cancelled' => 'Cancelled'] as $k => $l): ?>
        <a href="<?= site_url('admin/bookings' . ($k ? '?status=' . $k : '')) ?>" class="btn btn-sm <?= $status === $k ? 'btn-tk' : 'btn-outline-secondary' ?>"><?= $l ?></a>
    <?php endforeach ?>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 small datatable">
    <thead><tr><th>Kode</th><th>Event</th><th>Customer</th><th>Kontak</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($bookings as $b): ?>
        <tr><td><?= esc($b['booking_code']) ?></td><td><?= esc($b['event_name']) ?></td><td><?= esc($b['user_name']) ?></td>
            <td><?= esc($b['contact_name']) ?><br><?= esc($b['contact_email']) ?></td><td><?= esc($b['booking_date']) ?></td>
            <td><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td>
            <td><?php if ($b['status'] === 'Paid'): ?>
                <form action="<?= site_url('admin/bookings/' . $b['id'] . '/refund') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Refund booking ini? Tiket akan dibatalkan.')">Refund</button>
                </form>
            <?php endif ?></td></tr>
    <?php endforeach ?>
    
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
