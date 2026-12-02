<!doctype html>
<html><head><meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#0f172a; }
    .head { background:#123B72; color:#fff; padding:14px; }
    .box { border:1px solid #cbd5e1; padding:14px; }
    td { padding:3px 6px; vertical-align: top; }
</style></head>
<body>
<div class="head"><strong style="font-size:18px">TIKETIN</strong> &middot; E-Ticket</div>
<div class="box">
    <h2 style="margin:0 0 6px"><?= esc($ticket['event_name']) ?></h2>
    <table>
        <tr><td>Tanggal</td><td><?= esc(date('d M Y', strtotime($ticket['event_date']))) ?>, <?= esc(substr($ticket['start_time'], 0, 5)) ?></td></tr>
        <tr><td>Lokasi</td><td><?= esc($ticket['venue']) ?>, <?= esc($ticket['address']) ?></td></tr>
        <tr><td>Peserta</td><td><?= esc($ticket['attendee_name']) ?></td></tr>
        <tr><td>Kategori</td><td><?= esc($ticket['ticket_name']) ?></td></tr>
        <tr><td>No. Tiket</td><td><?= esc($ticket['ticket_code']) ?></td></tr>
        <tr><td>No. Booking</td><td><?= esc($ticket['booking_code']) ?></td></tr>
        <tr><td>Status</td><td><?= esc($ticket['status']) ?></td></tr>
    </table>
    <div style="text-align:center; margin-top:10px"><img src="<?= $qr ?>" width="200" height="200"></div>
    <p style="text-align:center; font-size:10px">Tunjukkan QR ini ke petugas saat check-in. Berlaku untuk 1 orang, 1 kali masuk.</p>
</div>
</body></html>
