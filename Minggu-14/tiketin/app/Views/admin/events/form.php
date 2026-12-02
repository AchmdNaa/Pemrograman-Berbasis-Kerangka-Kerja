<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f, $d = '') => old($f, $event[$f] ?? $d); ?>
<h3 class="mb-3"><?= esc($title) ?></h3>
<div class="card"><div class="card-body">
<form action="<?= $event ? site_url('admin/events/' . $event['id']) : site_url('admin/events') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($event): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Nama event</label><input name="event_name" class="form-control" value="<?= esc($v('event_name')) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <?php foreach ($categories as $c): ?>
                    <option value="<?= esc($c['id']) ?>" <?= $v('category_id') == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                <?php endforeach ?>
            </select></div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control"><?= esc($v('description')) ?></textarea></div>
        <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="event_date" class="form-control" value="<?= esc($v('event_date')) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Jam mulai</label><input type="time" name="start_time" class="form-control" value="<?= esc(substr((string) $v('start_time'), 0, 5)) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Jam selesai</label><input type="time" name="end_time" class="form-control" value="<?= esc(substr((string) $v('end_time'), 0, 5)) ?>"></div>
        <div class="col-md-6"><label class="form-label">Venue</label><input name="venue" class="form-control" value="<?= esc($v('venue')) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Alamat</label><input name="address" class="form-control" value="<?= esc($v('address')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Poster (JPG/PNG/WEBP, maks 2MB)</label><input type="file" name="poster" accept="image/jpeg,image/png,image/webp" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Status publikasi</label>
            <select name="status" class="form-select">
                <?php foreach (['draft', 'published', 'archived'] as $s): ?>
                    <option value="<?= $s ?>" <?= $v('status', 'draft') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach ?>
            </select></div>
    </div>
    <button class="btn btn-tk mt-3">Simpan</button>
    <a href="<?= site_url('admin/events') ?>" class="btn btn-link mt-3">Batal</a>
</form>
</div></div>
<?= $this->endSection() ?>
