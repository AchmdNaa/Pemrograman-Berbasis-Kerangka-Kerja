<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-7"><div class="card"><div class="card-body">
        <div class="d-flex justify-content-between">
            <h4>Booking <?= esc($booking['booking_code']) ?></h4>
            <div><?= status_badge($booking['status']) ?></div>
        </div>
        <p class="text-muted mb-2"><?= esc($booking['event_name']) ?> &middot; <?= esc($booking['event_date']) ?> <?= esc(substr($booking['start_time'], 0, 5)) ?> &middot; <?= esc($booking['venue']) ?></p>
        <p class="small">Pemesan: <?= esc($booking['contact_name']) ?> (<?= esc($booking['contact_email']) ?>)</p>
        <table class="table">
            <thead><tr><th>Tiket</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $i): ?>
                <tr><td><?= esc($i['ticket_name']) ?></td><td><?= rupiah($i['unit_price']) ?></td><td><?= esc($i['quantity']) ?></td><td class="text-end"><?= rupiah($i['subtotal']) ?></td></tr>
            <?php endforeach ?>
            <tr><td colspan="3">Subtotal</td><td class="text-end"><?= rupiah($booking['subtotal']) ?></td></tr>
            <tr><td colspan="3">Biaya admin</td><td class="text-end"><?= rupiah($booking['admin_fee']) ?></td></tr>
            <tr><td colspan="3">Diskon</td><td class="text-end">-<?= rupiah($booking['discount']) ?></td></tr>
            <tr class="fw-bold"><td colspan="3">Total</td><td class="text-end"><?= rupiah($booking['total_amount']) ?></td></tr>
            </tbody>
        </table>

        <?php if ($payments): ?>
            <h6>Riwayat pembayaran</h6>
            <ul class="small">
                <?php foreach ($payments as $p): ?>
                    <li><?= esc($p['payment_reference']) ?> &middot; <?= esc($p['payment_method']) ?> &middot; <?= status_badge($p['payment_status']) ?> <?= esc($p['paid_at']) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div></div></div>

    <div class="col-lg-5"><div class="card"><div class="card-body">
        <?php if ($booking['status'] === 'Pending'): ?>
            <?php $manual = array_filter($payments, static fn ($p) => $p['payment_method'] === 'manual' && $p['payment_status'] === 'Pending'); ?>
            <?php if ($manual): ?>
                <div class="alert alert-info small">
                    <strong>Menunggu verifikasi admin.</strong><br>
                    Transfer <strong><?= rupiah($booking['total_amount']) ?></strong> ke <strong><?= esc(setting('Tiketin.bankAccount')) ?></strong>
                    dengan berita <code><?= esc($booking['booking_code']) ?></code>.
                </div>
            <?php endif ?>
            <h5>Pembayaran</h5>
            <p>Bayar sebelum <strong><?= esc($booking['expired_at']) ?></strong>
               (<span id="countdown" data-expire="<?= esc(strtotime($booking['expired_at'])) ?>">--:--</span>)</p>
            <form action="<?= site_url('customer/payments') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                <select name="method" class="form-select mb-3">
                    <?php foreach ($methods as $key => $label): ?><option value="<?= esc($key) ?>"><?= esc($label) ?></option><?php endforeach ?>
                </select>
                <button class="btn btn-tk w-100">Bayar <?= rupiah($booking['total_amount']) ?></button>
            </form>
            <form action="<?= site_url('customer/bookings/' . esc($booking['booking_code'], 'url') . '/cancel') ?>" method="post" class="mt-2">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger w-100" onclick="return confirm('Batalkan booking ini?')">Batalkan booking</button>
            </form>
        <?php elseif ($booking['status'] === 'Paid'): ?>
            <h5 class="text-success"><i class="bi bi-check-circle"></i> Lunas</h5>
            <a href="<?= site_url('customer/tickets') ?>" class="btn btn-tk w-100 mb-2">Lihat e-ticket</a>
            <a href="<?= site_url('customer/bookings/' . esc($booking['booking_code'], 'url') . '/receipt') ?>" class="btn btn-outline-secondary w-100 mb-2"><i class="bi bi-receipt"></i> Unduh bukti transaksi</a>
            <form action="<?= site_url('customer/bookings/' . esc($booking['booking_code'], 'url') . '/resend') ?>" method="post">
                <?= csrf_field() ?>
                <button class="btn btn-outline-secondary w-100"><i class="bi bi-envelope"></i> Kirim e-ticket ke email</button>
            </form>
        <?php else: ?>
            <h5>Booking <?= esc($booking['status']) ?></h5>
            <p class="text-muted">Stok tiket sudah dikembalikan. Silakan pesan ulang.</p>
        <?php endif ?>
    </div></div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    // Countdown hanya kosmetik. Batas waktu yang berlaku tetap dicek di SERVER.
    const el = document.getElementById('countdown');
    if (el) {
        const exp = parseInt(el.dataset.expire, 10) * 1000;
        const tick = () => {
            const s = Math.max(0, Math.floor((exp - Date.now()) / 1000));
            el.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
            if (s === 0) location.reload(); else setTimeout(tick, 1000);
        };
        tick();
    }
</script>
<?= $this->endSection() ?>
