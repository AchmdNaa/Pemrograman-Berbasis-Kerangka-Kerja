<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($f) => old($f, $user[$f] ?? ''); ?>
<h3 class="mb-3"><?= esc($title) ?></h3>
<div class="card" style="max-width:600px"><div class="card-body">
<form action="<?= $user ? site_url('admin/users/' . $user['id']) : site_url('admin/users') ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($user): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
    <label class="form-label">Nama</label><input name="name" class="form-control mb-2" value="<?= esc($v('name')) ?>" required>
    <label class="form-label">Email</label><input name="email" type="email" class="form-control mb-2" value="<?= esc($v('email')) ?>" required>
    <label class="form-label">No. HP</label><input name="phone" class="form-control mb-2" value="<?= esc($v('phone')) ?>">
    <label class="form-label">Role</label>
    <select name="role_id" class="form-select mb-2">
        <?php foreach ($roles as $r): ?><option value="<?= esc($r['id']) ?>" <?= $v('role_id') == $r['id'] ? 'selected' : '' ?>><?= esc($r['description']) ?></option><?php endforeach ?>
    </select>
    <label class="form-label">Password <?= $user ? '(kosongkan kalau tidak diubah)' : '' ?></label>
    <input name="password" type="password" class="form-control mb-3" <?= $user ? '' : 'required' ?> minlength="8">
    <button class="btn btn-tk">Simpan</button> <a href="<?= site_url('admin/users') ?>" class="btn btn-link">Batal</a>
</form>
</div></div>
<?= $this->endSection() ?>
