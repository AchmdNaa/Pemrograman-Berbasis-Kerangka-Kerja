<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <?php if ($event['poster']): ?><img src="<?= base_url('uploads/posters/' . esc($event['poster'], 'url')) ?>" class="card-img-top" style="max-height:360px;object-fit:cover" alt=""><?php endif ?>
            <div class="card-body">
                <span class="badge text-bg-warning"><?= esc($event['category_name']) ?></span>
                <h2 class="mt-2"><?= esc($event['event_name']) ?></h2>
                <p class="text-muted">
                    <i class="bi bi-calendar"></i> <?= esc(date('l, d M Y', strtotime($event['event_date']))) ?> &middot;
                    <?= esc(substr($event['start_time'], 0, 5)) ?><?= $event['end_time'] ? ' - ' . esc(substr($event['end_time'], 0, 5)) : '' ?><br>
                    <i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?>, <?= esc($event['address']) ?>
                </p>
                <?php /* nl2br(esc()) : escape DULU baru ubah newline -> aman dari XSS */ ?>
                <p><?= nl2br(esc($event['description'])) ?></p>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h5>Pilih Tiket</h5>
            <form action="<?= site_url('customer/bookings') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">
                <?php $now = date('Y-m-d H:i:s'); ?>
                <?php foreach ($tickets as $t): ?>
                    <?php
                    $onSale = (! $t['sale_start'] || $now >= $t['sale_start']) && (! $t['sale_end'] || $now <= $t['sale_end']);
                    $avail  = max(0, (int) $t['available']);
                    ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <strong><?= esc($t['ticket_name']) ?></strong><br>
                            <span class="text-primary"><?= rupiah($t['price']) ?></span>
                            <small class="text-muted d-block">Sisa <?= $avail ?> &middot; maks <?= esc($t['max_per_order']) ?>/pesanan</small>
                        </div>
                        <?php if ($avail === 0): ?>
                            <span class="badge text-bg-danger">Habis</span>
                        <?php elseif (! $onSale): ?>
                            <span class="badge text-bg-secondary">Belum/sudah tutup</span>
                        <?php else: ?>
                            <input type="number" name="qty[<?= esc($t['id']) ?>]" class="form-control" style="width:80px"
                                   min="0" max="<?= min($avail, (int) $t['max_per_order']) ?>" value="<?= esc(old('qty.' . $t['id'], 0)) ?>">
                        <?php endif ?>
                    </div>
                <?php endforeach ?>

                <?php if (session('role') === 'customer'): ?>
                    <h6 class="mt-3">Data Pemesan</h6>
                    <input name="contact_name" class="form-control mb-2" placeholder="Nama lengkap" value="<?= esc(old('contact_name', session('user_name'))) ?>" required>
                    <input name="contact_email" type="email" class="form-control mb-2" placeholder="Email" value="<?= esc(old('contact_email')) ?>" required>
                    <input name="contact_phone" class="form-control mb-3" placeholder="No. HP" value="<?= esc(old('contact_phone')) ?>">
                    <button class="btn btn-tk w-100">Pesan Sekarang</button>
                    <small class="text-muted">Harga final dihitung server. Biaya admin <?= rupiah(config('Tiketin')->adminFee) ?>.</small>
                <?php elseif (! session('user_id')): ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-tk w-100 mt-3">Login untuk memesan</a>
                <?php else: ?>
                    <p class="text-muted mt-3 mb-0">Pemesanan hanya untuk akun customer.</p>
                <?php endif ?>
            </form>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
