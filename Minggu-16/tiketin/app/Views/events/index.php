<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Daftar Event</h3>
<form method="get" class="row g-2 mb-4">
    <div class="col-md-6"><input name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari event..."></div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= esc($c['id']) ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-tk w-100">Filter</button></div>
</form>
<div class="row">
    <?php foreach ($events as $event): ?><?= view('partials/event_card', ['event' => $event]) ?><?php endforeach ?>
    <?php if (! $events): ?><p class="text-muted">Event tidak ditemukan.</p><?php endif ?>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
