<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Check-in Tiket</h3>
<div class="row g-4">
    <div class="col-lg-6"><div class="card"><div class="card-body">
        <form method="get" class="mb-3">
            <label class="form-label">Event</label>
            <select name="event" class="form-select" onchange="this.form.submit()">
                <?php foreach ($events as $e): ?>
                    <option value="<?= esc($e['id']) ?>" <?= $eventId == $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?> (<?= esc($e['event_date']) ?>)</option>
                <?php endforeach ?>
            </select>
        </form>
        <?php if (! $events): ?><p class="text-muted">Anda belum ditugaskan di event mana pun.</p><?php endif ?>

        <div id="reader" class="mb-3" style="max-width:400px"></div>
        <button type="button" id="startScan" class="btn btn-tk mb-3"><i class="bi bi-camera"></i> Buka kamera scanner</button>

        <form id="scanForm" action="<?= site_url('officer/checkin') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="event_id" value="<?= esc($eventId) ?>">
            <label class="form-label">Atau input token QR manual</label>
            <div class="input-group">
                <input name="token" id="token" class="form-control" placeholder="64 karakter token" autocomplete="off">
                <button class="btn btn-outline-primary">Validasi</button>
            </div>
        </form>

        <?php $scan = session()->getFlashdata('scan'); ?>
        <div id="result" class="mt-3">
            <?php if ($scan): ?>
                <div class="alert alert-<?= $scan['ok'] ? 'success' : 'danger' ?>">
                    <strong><?= esc($scan['message']) ?></strong>
                    <?php if ($scan['ticket']): ?><br><?= esc($scan['ticket']['attendee_name']) ?> &middot; <?= esc($scan['ticket']['ticket_name']) ?> &middot; <?= esc($scan['ticket']['ticket_code']) ?><?php endif ?>
                </div>
            <?php endif ?>
        </div>
    </div></div></div>

    <div class="col-lg-6"><div class="card"><div class="card-body">
        <h6>Riwayat check-in terbaru</h6>
        <table class="table table-sm small">
            <thead><tr><th>Waktu</th><th>Tiket</th><th>Peserta</th><th>Kategori</th><th>Petugas</th></tr></thead>
            <?php foreach ($history as $h): ?>
                <tr><td><?= esc($h['checkin_time']) ?></td><td><?= esc($h['ticket_code']) ?></td><td><?= esc($h['attendee_name']) ?></td><td><?= esc($h['ticket_name']) ?></td><td><?= esc($h['officer']) ?></td></tr>
            <?php endforeach ?>
        </table>
    </div></div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/html5-qrcode/html5-qrcode.min.js') ?>"></script>
<script>
    const form = document.getElementById('scanForm');
    const result = document.getElementById('result');
    let busy = false;

    // Tampilkan hasil pakai textContent (BUKAN innerHTML) -> data dari server tidak bisa jadi XSS
    function show(data) {
        const div = document.createElement('div');
        div.className = 'alert alert-' + (data.ok ? 'success' : 'danger');
        const strong = document.createElement('strong');
        strong.textContent = data.message;
        div.appendChild(strong);
        if (data.ticket) {
            div.appendChild(document.createElement('br'));
            div.appendChild(document.createTextNode(`${data.ticket.attendee_name} · ${data.ticket.ticket_name} · ${data.ticket.ticket_code}`));
        }
        result.replaceChildren(div);
    }

    async function submitToken(token) {
        if (busy) return;
        busy = true;
        const fd = new FormData(form);
        fd.set('token', token);
        try {
            const res = await fetch(form.action, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            show(data);
            // CSRF token di-regenerate tiap request, update hidden field
            if (data.csrf) form.querySelector('input[name="<?= csrf_token() ?>"]').value = data.csrf;
        } catch (e) {
            show({ ok: false, message: 'Gagal menghubungi server.' });
        }
        setTimeout(() => busy = false, 2000); // jeda supaya QR yang sama tidak terkirim berkali-kali
    }

    document.getElementById('startScan').addEventListener('click', () => {
        const scanner = new Html5Qrcode('reader');
        scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: 250 }, text => submitToken(text))
            .catch(err => show({ ok: false, message: 'Kamera tidak bisa dibuka: ' + err }));
    });
</script>
<?= $this->endSection() ?>
