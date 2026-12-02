<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3><?= esc($event['event_name']) ?></h3>
<p class="text-muted"><?= esc($event['event_date']) ?> &middot; <?= esc($event['venue']) ?> &middot; <?= status_badge($event['status']) ?></p>

<div class="card mb-4"><div class="card-body">
    <h5>Kategori Tiket</h5>
    <?php /* <form> tidak boleh membungkus <td>, jadi input di tabel dihubungkan ke form lewat atribut form="id" */ ?>
    <?php foreach ($tickets as $t): ?>
        <form id="tk<?= esc($t['id']) ?>" action="<?= site_url('admin/tickets/' . $t['id']) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="_method" value="PUT"></form>
    <?php endforeach ?>
    <form id="tknew" action="<?= site_url("admin/events/{$event['id']}/tickets") ?>" method="post"><?= csrf_field() ?></form>
    <div class="table-responsive"><table class="table align-middle small">
        <thead><tr><th>Nama</th><th>Harga</th><th>Kuota</th><th>Maks/order</th><th>Mulai jual</th><th>Selesai jual</th><th>Status</th><th>Reserved / Sold / Sisa</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <?php $fid = 'tk' . $t['id']; ?>
                    <td><input form="<?= $fid ?>" name="ticket_name" class="form-control form-control-sm" value="<?= esc($t['ticket_name']) ?>"></td>
                    <td><input form="<?= $fid ?>" name="price" class="form-control form-control-sm" value="<?= esc((int) $t['price']) ?>"></td>
                    <td><input form="<?= $fid ?>" name="quota" type="number" class="form-control form-control-sm" value="<?= esc($t['quota']) ?>" style="width:80px"></td>
                    <td><input form="<?= $fid ?>" name="max_per_order" type="number" class="form-control form-control-sm" value="<?= esc($t['max_per_order']) ?>" style="width:70px"></td>
                    <td><input form="<?= $fid ?>" name="sale_start" type="datetime-local" class="form-control form-control-sm" value="<?= $t['sale_start'] ? esc(date('Y-m-d\TH:i', strtotime($t['sale_start']))) : '' ?>"></td>
                    <td><input form="<?= $fid ?>" name="sale_end" type="datetime-local" class="form-control form-control-sm" value="<?= $t['sale_end'] ? esc(date('Y-m-d\TH:i', strtotime($t['sale_end']))) : '' ?>"></td>
                    <td><select form="<?= $fid ?>" name="status" class="form-select form-select-sm">
                        <option value="active" <?= $t['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="inactive" <?= $t['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                    </select></td>
                    <td><?= esc($t['reserved_qty']) ?> / <?= esc($t['sold_qty']) ?> / <strong><?= esc($t['available']) ?></strong></td>
                    <td><button form="<?= $fid ?>" class="btn btn-sm btn-outline-primary">Simpan</button></td>
            </tr>
        <?php endforeach ?>
        <tr class="table-light">
            <?php $fid = 'tknew'; ?>
                <td><input form="<?= $fid ?>" name="ticket_name" class="form-control form-control-sm" placeholder="mis. VIP" required></td>
                <td><input form="<?= $fid ?>" name="price" class="form-control form-control-sm" placeholder="250000" required></td>
                <td><input form="<?= $fid ?>" name="quota" type="number" class="form-control form-control-sm" placeholder="100" required></td>
                <td><input form="<?= $fid ?>" name="max_per_order" type="number" class="form-control form-control-sm" value="5" required></td>
                <td><input form="<?= $fid ?>" name="sale_start" type="datetime-local" class="form-control form-control-sm"></td>
                <td><input form="<?= $fid ?>" name="sale_end" type="datetime-local" class="form-control form-control-sm"></td>
                <td><select form="<?= $fid ?>" name="status" class="form-select form-select-sm"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></td>
                <td></td>
                <td><button form="tknew" class="btn btn-sm btn-tk">Tambah</button></td>
        </tr>
        </tbody>
    </table></div>
</div></div>

<div class="card"><div class="card-body">
    <h5>Petugas Check-in (Ticket Officer)</h5>
    <form action="<?= site_url("admin/events/{$event['id']}/officers") ?>" method="post">
        <?= csrf_field() ?>
        <?php foreach ($officers as $o): ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="officers[]" value="<?= esc($o['id']) ?>" id="o<?= esc($o['id']) ?>" <?= in_array($o['id'], $assigned) ? 'checked' : '' ?>>
                <label class="form-check-label" for="o<?= esc($o['id']) ?>"><?= esc($o['name']) ?> (<?= esc($o['email']) ?>)</label>
            </div>
        <?php endforeach ?>
        <?php if (! $officers): ?><p class="text-muted">Belum ada user dengan role officer.</p><?php endif ?>
        <button class="btn btn-sm btn-tk mt-2">Simpan petugas</button>
    </form>
</div></div>
<?= $this->endSection() ?>
