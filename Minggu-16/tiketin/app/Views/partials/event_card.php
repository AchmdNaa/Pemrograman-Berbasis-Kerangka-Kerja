<div class="<?= $col ?? 'col-md-4' ?> mb-4">
    <div class="card h-100">
        <?php if ($event['poster']): ?>
            <img src="<?= base_url('uploads/posters/' . esc($event['poster'], 'url')) ?>" class="card-img-top poster" alt="">
        <?php else: ?>
            <div class="poster d-flex align-items-center justify-content-center card-img-top"><i class="bi bi-image fs-1 text-white"></i></div>
        <?php endif ?>
        <div class="card-body">
            <span class="badge text-bg-warning mb-2"><?= esc($event['category_name']) ?></span>
            <h5 class="card-title"><?= esc($event['event_name']) ?></h5>
            <p class="small text-muted mb-1"><i class="bi bi-calendar"></i> <?= esc(date('d M Y', strtotime($event['event_date']))) ?>, <?= esc(substr($event['start_time'], 0, 5)) ?></p>
            <p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></p>
            <?php if (isset($event['min_price']) && $event['min_price'] !== null): ?>
                <p class="small mb-2">Mulai <strong class="text-primary"><?= rupiah($event['min_price']) ?></strong></p>
            <?php endif ?>
            <a href="<?= site_url('events/' . esc($event['slug'], 'url')) ?>" class="btn btn-tk btn-sm stretched-link">Lihat detail</a>
        </div>
    </div>
</div>
