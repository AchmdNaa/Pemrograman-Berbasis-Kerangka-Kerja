<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="event-media" style="height:300px;border-radius:1rem 1rem 0 0">
                <?php if ($event['poster']): ?>
                    <img src="<?= base_url('uploads/posters/' . esc($event['poster'], 'url')) ?>" alt="Poster <?= esc($event['event_name'], 'attr') ?>">
                <?php else: ?>
                    <div class="ph ph-<?= (int) $event['id'] % 5 ?>"><i class="bi bi-<?= category_icon($event['category_name']) ?>"></i></div>
                <?php endif ?>
                <span class="tag" style="background:var(--tk-accent);color:var(--tk-navy)"><?= esc($event['category_name']) ?></span>
                <h2 class="title" style="font-size:2rem"><?= esc($event['event_name']) ?></h2>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="bi bi-calendar-event text-tk"></i> <?= esc(tgl_id($event['event_date'])) ?> &middot;
                    <?= esc(substr($event['start_time'], 0, 5)) ?><?= $event['end_time'] ? ' - ' . esc(substr($event['end_time'], 0, 5)) : '' ?><br>
                    <i class="bi bi-geo-alt text-tk"></i> <?= esc($event['venue']) ?>, <?= esc($event['address']) ?>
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
