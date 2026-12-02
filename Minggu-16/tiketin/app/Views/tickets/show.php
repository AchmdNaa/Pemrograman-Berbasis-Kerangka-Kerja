<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card text-center"><div class="card-body p-4">
    <h4><?= esc($ticket['event_name']) ?></h4>
    <p class="text-muted"><?= esc($ticket['event_date']) ?> &middot; <?= esc(substr($ticket['start_time'], 0, 5)) ?> &middot; <?= esc($ticket['venue']) ?></p>
    <img src="<?= esc($qr, 'attr') ?>" alt="QR Code" class="img-fluid my-2" style="max-width:260px">
    <p class="mb-1"><strong><?= esc($ticket['attendee_name']) ?></strong> &middot; <?= esc($ticket['ticket_name']) ?></p>
    <p class="mb-1">No. tiket <code><?= esc($ticket['ticket_code']) ?></code> &middot; Booking <code><?= esc($ticket['booking_code']) ?></code></p>
    <p><?= status_badge($ticket['status']) ?></p>
    <a href="<?= site_url('customer/tickets/' . esc($ticket['ticket_code'], 'url') . '/pdf') ?>" class="btn btn-tk">Unduh PDF</a>
    <p class="small text-muted mt-3">Jangan bagikan QR ini. Satu QR hanya berlaku untuk satu kali check-in.</p>
</div></div></div></div>
<?= $this->endSection() ?>
