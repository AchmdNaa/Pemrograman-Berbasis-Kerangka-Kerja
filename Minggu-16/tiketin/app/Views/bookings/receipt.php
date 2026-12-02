<!doctype html>
<html><head><meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color:#0f172a; }
    .head { background:#123B72; color:#fff; padding:12px; }
    table { width:100%; border-collapse: collapse; } td, th { padding:4px 6px; border-bottom:1px solid #e2e8f0; text-align:left; }
    .r { text-align:right; }
</style></head>
<body>
<div class="head"><strong style="font-size:16px">TIKETIN</strong> &middot; Bukti Transaksi</div>
<p>No. Booking: <strong><?= esc($booking['booking_code']) ?></strong><br>
   Tanggal pesan: <?= esc($booking['booking_date']) ?><br>
   Pemesan: <?= esc($booking['contact_name']) ?> (<?= esc($booking['contact_email']) ?>)<br>
   Event: <?= esc($booking['event_name']) ?>, <?= esc($booking['event_date']) ?> &middot; <?= esc($booking['venue']) ?></p>
<table>
    <tr><th>Tiket</th><th class="r">Harga</th><th class="r">Qty</th><th class="r">Subtotal</th></tr>
    <?php foreach ($items as $i): ?>
        <tr><td><?= esc($i['ticket_name']) ?></td><td class="r"><?= rupiah($i['unit_price']) ?></td><td class="r"><?= esc($i['quantity']) ?></td><td class="r"><?= rupiah($i['subtotal']) ?></td></tr>
    <?php endforeach ?>
    <tr><td colspan="3">Biaya admin</td><td class="r"><?= rupiah($booking['admin_fee']) ?></td></tr>
    <tr><td colspan="3">Diskon</td><td class="r">-<?= rupiah($booking['discount']) ?></td></tr>
    <tr><th colspan="3">Total dibayar</th><th class="r"><?= rupiah($booking['total_amount']) ?></th></tr>
</table>
<?php if ($payment): ?>
<p>Pembayaran: <?= esc($payment['payment_reference']) ?> &middot; <?= esc($payment['payment_method']) ?> &middot; <?= esc($payment['payment_status']) ?> &middot; <?= esc($payment['paid_at']) ?></p>
<?php endif ?>
<p>Status booking: <strong><?= esc($booking['status']) ?></strong></p>
<p style="font-size:9px;color:#64748b">Dokumen ini dibuat otomatis oleh sistem dan sah tanpa tanda tangan.</p>
</body></html>
