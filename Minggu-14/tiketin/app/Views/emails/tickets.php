<p>Halo <?= esc($tickets[0]['attendee_name']) ?>,</p>
<p>Pembayaran booking <strong><?= esc($tickets[0]['booking_code']) ?></strong> sudah kami terima.
   E-ticket untuk <strong><?= esc($tickets[0]['event_name']) ?></strong> terlampir (<?= count($tickets) ?> tiket).</p>
<ul>
    <?php foreach ($tickets as $t): ?><li><?= esc($t['ticket_code']) ?> &middot; <?= esc($t['ticket_name']) ?></li><?php endforeach ?>
</ul>
<p>Tunjukkan QR Code pada tiket saat check-in. Satu QR berlaku untuk satu kali masuk.</p>
