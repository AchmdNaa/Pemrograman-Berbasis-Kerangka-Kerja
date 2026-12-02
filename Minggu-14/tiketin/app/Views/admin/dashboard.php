<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3"><?= esc($title) ?></h3>
<div class="row g-3 mb-4">
    <?php foreach ([
        ['Event', $stats['events'], 'calendar-event'],
        ['Tiket terjual', $stats['sold'], 'ticket'],
        ['Tiket tersedia', $stats['available'], 'box'],
        ['Transaksi lunas', $stats['trx'], 'receipt'],
        ['Pendapatan', rupiah($stats['revenue']), 'cash-stack'],
        ['Check-in', $stats['checkins'], 'qr-code-scan'],
    ] as [$label, $val, $icon]): ?>
        <div class="col-6 col-md-4 col-lg-2"><div class="card p-3">
            <small class="text-muted"><i class="bi bi-<?= $icon ?>"></i> <?= esc($label) ?></small>
            <h4 class="mb-0"><?= esc($val) ?></h4>
        </div></div>
    <?php endforeach ?>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card"><div class="card-body">
        <h6>Pendapatan 14 hari terakhir</h6>
        <canvas id="chart" height="140"></canvas>
    </div></div></div>
    <div class="col-lg-5"><div class="card"><div class="card-body">
        <h6>Transaksi terbaru</h6>
        <table class="table table-sm small">
            <?php foreach ($stats['recent'] as $r): ?>
                <tr><td><?= esc($r['booking_code']) ?><br><span class="text-muted"><?= esc($r['event_name']) ?></span></td>
                    <td><?= rupiah($r['total_amount']) ?></td><td><?= status_badge($r['status']) ?></td></tr>
            <?php endforeach ?>
        </table>
    </div></div></div>
</div>
<div class="row g-3 mt-1">
    <div class="col-lg-5"><div class="card"><div class="card-body">
        <h6>Acara populer</h6>
        <ol class="mb-0 ps-3 small">
            <?php foreach ($stats['popular'] as $p): ?>
                <li class="mb-1"><?= esc($p['event_name']) ?> <span class="text-muted">&middot; <?= esc($p['sold']) ?> tiket terjual</span></li>
            <?php endforeach ?>
            <?php if (! $stats['popular']): ?><li class="text-muted">Belum ada data.</li><?php endif ?>
        </ol>
    </div></div></div>
    <div class="col-lg-7"><div class="card"><div class="card-body">
        <h6><?= session('role') === 'organizer' ? 'Acara yang Anda kelola' : 'Statistik per acara' ?></h6>
        <div class="table-responsive"><table class="table table-sm small mb-0">
            <thead><tr><th>Acara</th><th>Kuota</th><th>Terjual</th><th>Tersedia</th><th>Pendapatan</th><th>Peserta</th><th>Hadir</th></tr></thead>
            <?php foreach ($stats['perEvent'] as $e): ?>
                <tr><td><?= esc($e['event_name']) ?></td><td><?= esc($e['quota']) ?></td><td><?= esc($e['sold']) ?></td><td><?= esc($e['available']) ?></td>
                    <td><?= rupiah($e['revenue']) ?></td><td><?= esc($e['participants']) ?></td>
                    <td><?= esc($e['attended']) ?><?= $e['participants'] > 0 ? ' (' . round($e['attended'] / $e['participants'] * 100) . '%)' : '' ?></td></tr>
            <?php endforeach ?>
        </table></div>
    </div></div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/chartjs/chart.umd.js') ?>"></script>
<script>
    // json_encode + JSON_HEX_TAG mengubah < dan > jadi \u003C / \u003E, jadi data dari DB
    // tidak bisa menutup tag script lebih awal (cegah XSS). Catatan: komentar JS pun tidak boleh
    // berisi teks penutup tag script, karena HTML parser memotong di situ.
    const daily = <?= json_encode($stats['daily'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    new Chart(document.getElementById('chart'), {
        type: 'bar',
        data: { labels: daily.map(d => d.d), datasets: [{ label: 'Pendapatan (Rp)', data: daily.map(d => +d.revenue), backgroundColor: '#5B2EE0', borderRadius: 6, maxBarThickness: 48 }] },
        options: { plugins: { legend: { display: false } } }
    });
</script>
<?= $this->endSection() ?>
