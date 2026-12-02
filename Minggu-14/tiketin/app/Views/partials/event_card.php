<?php
// Kartu event mengikuti mockup: foto + judul overlay, badge Populer/Baru, tombol favorit, tanggal, lokasi, "Mulai dari", Beli Tiket
$url   = site_url('events/' . esc($event['slug'], 'url'));
$isHot = isset($event['sold']) && (int) $event['sold'] > 0;
$isNew = ! $isHot && ! empty($event['created_at']) && strtotime($event['created_at']) >= strtotime('-7 days');
?>
<div class="<?= $col ?? 'col-sm-6 col-lg-4' ?> mb-4">
    <div class="card event-card h-100">
        <div class="event-media">
            <?php if ($event['poster']): ?>
                <img src="<?= base_url('uploads/posters/' . esc($event['poster'], 'url')) ?>" alt="Poster <?= esc($event['event_name'], 'attr') ?>">
            <?php else: ?>
                <div class="ph ph-<?= (int) $event['id'] % 5 ?>"><i class="bi bi-<?= category_icon($event['category_name'] ?? '') ?>"></i></div>
            <?php endif ?>
            <?php if ($isHot): ?><span class="tag tag-hot"><i class="bi bi-fire"></i> Populer</span>
            <?php elseif ($isNew): ?><span class="tag tag-new">Baru</span><?php endif ?>
            <button type="button" class="fav" data-fav="<?= (int) $event['id'] ?>" aria-label="Favorit"><i class="bi bi-heart"></i></button>
            <h5 class="title"><?= esc($event['event_name']) ?></h5>
        </div>
        <div class="card-body d-flex flex-column">
            <div class="meta"><i class="bi bi-calendar-event"></i> <?= esc(tgl_id($event['event_date'])) ?><?= ! empty($event['start_time']) ? ' · ' . esc(substr($event['start_time'], 0, 5)) : '' ?></div>
            <div class="meta mb-3"><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></div>
            <div class="d-flex justify-content-between align-items-end mt-auto">
                <div>
                    <?php if (isset($event['min_price']) && $event['min_price'] !== null): ?>
                        <div class="price-label">Mulai dari</div>
                        <div class="price"><?= (float) $event['min_price'] > 0 ? rupiah($event['min_price']) : 'Gratis' ?></div>
                    <?php else: ?>
                        <span class="badge bg-light text-dark"><?= esc($event['category_name'] ?? '') ?></span>
                    <?php endif ?>
                </div>
                <a href="<?= $url ?>" class="btn btn-tk btn-sm stretched-link">Beli Tiket</a>
            </div>
        </div>
    </div>
</div>
