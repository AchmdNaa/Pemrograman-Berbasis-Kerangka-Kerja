<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Laporan</h3>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-4"><select name="type" class="form-select">
        <?php foreach ($types as $k => $l): ?><option value="<?= esc($k) ?>" <?= $type === $k ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?>
    </select></div>
    <div class="col-md-2"><input type="date" name="from" value="<?= esc($from) ?>" class="form-control" title="Dari (laporan penjualan)"></div>
    <div class="col-md-2"><input type="date" name="to" value="<?= esc($to) ?>" class="form-control" title="Sampai"></div>
    <div class="col-md-4 d-flex gap-2 flex-wrap">
        <button class="btn btn-tk">Tampilkan</button>
        <?php $qs = http_build_query(['from' => $from, 'to' => $to]); ?>
        <a class="btn btn-outline-danger" href="<?= site_url("admin/reports/{$type}/pdf?{$qs}") ?>"><i class="bi bi-file-pdf"></i> PDF</a>
        <a class="btn btn-outline-success" href="<?= site_url("admin/reports/{$type}/xlsx?{$qs}") ?>"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <a class="btn btn-outline-secondary" href="<?= site_url("admin/reports/{$type}/csv?{$qs}") ?>">CSV</a>
    </div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-sm table-striped mb-0 small">
    <?php if ($rows): ?>
        <thead><tr><?php foreach (array_keys($rows[0]) as $h): ?><th><?= esc($h) ?></th><?php endforeach ?></tr></thead>
        <tbody><?php foreach ($rows as $r): ?><tr><?php foreach ($r as $c): ?><td><?= esc($c) ?></td><?php endforeach ?></tr><?php endforeach ?></tbody>
    <?php else: ?>
        <tr><td class="text-center text-muted">Tidak ada data.</td></tr>
    <?php endif ?>
</table></div></div>
<?= $this->endSection() ?>
