<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Data E-Ticket</h3>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-5"><select name="event" class="form-select">
        <option value="">Semua event</option>
        <?php foreach ($events as $e): ?><option value="<?= esc($e['id']) ?>" <?= $eventId == $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?>
    </select></div>
    <div class="col-md-3"><select name="status" class="form-select">
        <option value="">Semua status</option>
        <?php foreach (['Valid', 'Used', 'Cancelled'] as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
    </select></div>
    <div class="col-md-2"><button class="btn btn-tk w-100">Filter</button></div>
</form>
<div class="card"><div class="card-body table-responsive">
    <table class="table table-hover small datatable">
        <thead><tr><th>No. Tiket</th><th>Event</th><th>Kategori</th><th>Peserta</th><th>Booking</th><th>Terbit</th><th>Status</th><th>Check-in</th></tr></thead>
        <tbody>
        <?php foreach ($tickets as $t): ?>
            <tr><td><code><?= esc($t['ticket_code']) ?></code></td><td><?= esc($t['event_name']) ?></td><td><?= esc($t['ticket_name']) ?></td>
                <td><?= esc($t['attendee_name']) ?><br><span class="text-muted"><?= esc($t['attendee_email']) ?></span></td>
                <td><?= esc($t['booking_code']) ?></td><td><?= esc($t['issued_at']) ?></td><td><?= status_badge($t['status']) ?></td><td><?= esc($t['checkin_time']) ?></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div></div>
<?= $this->endSection() ?>
