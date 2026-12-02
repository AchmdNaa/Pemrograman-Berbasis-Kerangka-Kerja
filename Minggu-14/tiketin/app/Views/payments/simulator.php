<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card border-warning"><div class="card-body p-4">
    <span class="badge text-bg-warning mb-2">MODE SIMULASI (development)</span>
    <h4>Payment Gateway Simulator</h4>
    <p class="text-muted small">Halaman ini menggantikan halaman bayar Midtrans/Xendit. Tombol di bawah membuat notifikasi
        webhook yang ditandatangani HMAC, lalu diproses oleh <code>PaymentService::handleNotification()</code>,
        alur yang sama persis dengan <code>POST /webhooks/payment</code>.</p>
    <table class="table table-sm">
        <tr><th>Referensi</th><td><?= esc($payment['payment_reference']) ?></td></tr>
        <tr><th>Booking</th><td><?= esc($payment['booking_code']) ?></td></tr>
        <tr><th>Metode</th><td><?= esc($payment['payment_method']) ?></td></tr>
        <tr><th>Nominal</th><td class="fw-bold"><?= rupiah($payment['amount']) ?></td></tr>
        <tr><th>Status</th><td><?= status_badge($payment['payment_status']) ?></td></tr>
    </table>
    <?php if ($payment['payment_status'] === 'Pending'): ?>
        <form method="post" class="d-flex gap-2">
            <?= csrf_field() ?>
            <button name="status" value="paid" class="btn btn-success flex-fill">Simulasikan BERHASIL</button>
            <button name="status" value="failed" class="btn btn-outline-danger flex-fill">Simulasikan GAGAL</button>
        </form>
    <?php endif ?>
</div></div></div></div>
<?= $this->endSection() ?>
