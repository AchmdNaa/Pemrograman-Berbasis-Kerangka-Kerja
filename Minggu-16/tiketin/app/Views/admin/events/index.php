<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h3>Kelola Event</h3>
    <a href="<?= site_url('admin/events/new') ?>" class="btn btn-tk"><i class="bi bi-plus"></i> Tambah Event</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
    <thead><tr><th>Event</th><th>Kategori</th><th>Tanggal</th><th>Venue</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($events as $e): ?>
        <tr>
            <td><?= esc($e['event_name']) ?></td>
            <td><?= esc($e['category_name']) ?></td>
            <td><?= esc($e['event_date']) ?> <?= esc(substr($e['start_time'], 0, 5)) ?></td>
            <td><?= esc($e['venue']) ?></td>
            <td><?= status_badge($e['status']) ?></td>
            <td class="text-end text-nowrap">
                <a href="<?= site_url("admin/events/{$e['id']}/manage") ?>" class="btn btn-sm btn-tk">Tiket & Petugas</a>
                <a href="<?= site_url("admin/events/{$e['id']}/edit") ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form action="<?= site_url("admin/events/{$e['id']}") ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Arsipkan event ini?')">Arsipkan</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    <?php if (! $events): ?><tr><td colspan="6" class="text-center text-muted">Belum ada event.</td></tr><?php endif ?>
    </tbody>
</table></div></div>
<?= $this->endSection() ?>
