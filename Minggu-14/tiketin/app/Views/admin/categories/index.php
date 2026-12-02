<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-3">Kategori Event</h3>
<div class="row g-4">
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <h6>Tambah kategori</h6>
        <form action="<?= site_url('admin/categories') ?>" method="post">
            <?= csrf_field() ?>
            <input name="category_name" class="form-control mb-2" placeholder="Nama kategori" value="<?= esc(old('category_name')) ?>" required>
            <textarea name="description" class="form-control mb-2" rows="2" placeholder="Deskripsi (opsional)"><?= esc(old('description')) ?></textarea>
            <button class="btn btn-tk">Tambah</button>
        </form>
    </div></div></div>
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <table class="table align-middle datatable">
            <thead><tr><th>Nama</th><th>Deskripsi</th><th>Event</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><input form="cat<?= esc($c['id']) ?>" name="category_name" class="form-control form-control-sm" value="<?= esc($c['category_name']) ?>"></td>
                    <td><input form="cat<?= esc($c['id']) ?>" name="description" class="form-control form-control-sm" value="<?= esc($c['description']) ?>"></td>
                    <td><?= esc($c['total_events']) ?></td>
                    <td class="text-nowrap">
                        <form id="cat<?= esc($c['id']) ?>" action="<?= site_url('admin/categories/' . $c['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?><input type="hidden" name="_method" value="PUT">
                            <button class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                        <form action="<?= site_url('admin/categories/' . $c['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?><input type="hidden" name="_method" value="DELETE">
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div></div></div>
</div>
<?= $this->endSection() ?>
