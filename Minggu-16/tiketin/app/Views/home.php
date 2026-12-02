<?= $this->extend('layouts/main') ?>

<?= $this->section('hero') ?>
<!-- Hero mengikuti mockup "Landing Page TIKETIN: Temukan Event Favoritmu" -->
<section class="hero-tk">
    <div class="hero-dots" style="top:40px;right:6%"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-badge mb-3"><i class="bi bi-patch-check-fill text-accent"></i> Platform Tiket Event Terpercaya</span>
                <h1 class="mb-3">Temukan, Pesan, dan Nikmati Berbagai <span class="text-accent">Event Favoritmu</span></h1>
                <p class="lead mb-4">Konser, seminar, workshop, festival, olahraga, dan berbagai acara menarik lainnya &mdash; lebih mudah, aman, dan 100% online di <strong class="text-white"><?= esc(setting('Tiketin.appName')) ?></strong>.</p>
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="<?= site_url('events') ?>" class="btn btn-hero"><i class="bi bi-ticket-perforated"></i> Cari Event Sekarang <i class="bi bi-arrow-right"></i></a>
                    <a href="#cara-beli" class="btn btn-hero-outline"><i class="bi bi-play-circle"></i> Cara Beli Tiket</a>
                </div>
                <div class="row g-3">
                    <div class="col-md-4 hero-feature"><div class="ic"><i class="bi bi-lightning-charge-fill"></i></div><div><strong>Cepat &amp; Mudah</strong><small>Pemesanan online hanya beberapa klik</small></div></div>
                    <div class="col-md-4 hero-feature"><div class="ic"><i class="bi bi-shield-check"></i></div><div><strong>Aman &amp; Terpercaya</strong><small>Transaksi terenkripsi dan tiket resmi</small></div></div>
                    <div class="col-md-4 hero-feature"><div class="ic"><i class="bi bi-qr-code"></i></div><div><strong>E-Tiket (QR Code)</strong><small>Tiket digital, praktis, dan ramah lingkungan</small></div></div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-art" aria-hidden="true">
                    <div class="tcard t1"><small class="opacity-75">E-TICKET</small><div class="fw-bold">Music Fest</div><div class="barcode"></div></div>
                    <div class="tcard t2"><small class="opacity-75"><i class="bi bi-easel"></i> SEMINAR</small><div class="fw-bold">Tech Talk</div><div class="barcode"></div></div>
                    <div class="phone"><div class="screen">
                        <div class="brand"><i class="bi bi-ticket-perforated-fill"></i> TIKETIN</div>
                        <div class="qr"></div>
                        <div class="fw-bold small">E-Ticket Kamu</div>
                        <div class="small text-muted">Tunjukkan QR saat check-in</div>
                        <span class="badge bg-success mt-2">Valid</span>
                    </div></div>
                    <div class="tcard t3"><small class="opacity-75"><i class="bi bi-trophy"></i> OLAHRAGA</small><div class="fw-bold">Liga Pelajar</div><div class="barcode"></div></div>
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path fill="#F7F7FB" d="M0,60 C360,100 720,0 1080,40 C1260,60 1380,70 1440,60 L1440,90 L0,90 Z"/></svg>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Pencarian (PRD 9.2) ditaruh menempel di bawah hero agar hero tetap sama dengan mockup -->
<form action="<?= site_url('events') ?>" method="get" class="card p-3 mb-5" style="margin-top:-3.5rem;position:relative;z-index:5">
    <div class="row g-2">
        <div class="col-md-6"><div class="input-group"><span class="input-group-text bg-white"><i class="bi bi-search"></i></span><input name="q" class="form-control" placeholder="Cari nama event atau lokasi..."></div></div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $c): ?><option value="<?= esc($c['id']) ?>"><?= esc($c['category_name']) ?></option><?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-tk w-100">Cari Event</button></div>
    </div>
</form>

<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h3 class="section-title mb-0">Event Populer</h3>
        <a href="<?= site_url('events') ?>" class="fw-semibold text-decoration-none">Lihat Semua Event <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="pill-scroll mb-4">
        <a href="<?= site_url('events') ?>" class="pill-tk active">Semua Event</a>
        <?php foreach ($categories as $c): ?>
            <a href="<?= site_url('events?category=' . (int) $c['id']) ?>" class="pill-tk"><i class="bi bi-<?= category_icon($c['category_name']) ?>"></i> <?= esc($c['category_name']) ?> <small class="opacity-50">(<?= (int) $c['total_events'] ?>)</small></a>
        <?php endforeach ?>
    </div>
    <div class="row">
        <?php foreach ($popular as $event): ?><?= view('partials/event_card', ['event' => $event, 'col' => 'col-sm-6 col-lg-3']) ?><?php endforeach ?>
        <?php if (! $popular): ?><p class="text-muted">Belum ada event.</p><?php endif ?>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="section-title mb-0">Event Terbaru</h3>
        <a href="<?= site_url('events') ?>" class="fw-semibold text-decoration-none">Lihat Semua Event <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row">
        <?php foreach ($latest as $event): ?><?= view('partials/event_card', ['event' => $event, 'col' => 'col-sm-6 col-lg-3']) ?><?php endforeach ?>
        <?php if (! $latest): ?><p class="text-muted">Belum ada event.</p><?php endif ?>
    </div>
</section>

<!-- Cara Beli: 6 langkah sesuai gambar "Alur Customer TIKETIN: Pemesanan hingga E-Ticket" -->
<section id="cara-beli" class="mb-5" style="scroll-margin-top:90px">
    <div class="text-center mb-4">
        <h3 class="section-title">Cara Beli Tiket</h3>
        <p class="text-muted">Dari mencari event sampai menerima e-ticket, semuanya online.</p>
    </div>
    <?php $steps = [
        ['search', 'Mencari Event', 'Cari berdasarkan nama, kategori, atau lokasi.'],
        ['ticket-perforated', 'Memilih Tiket', 'Pilih kategori tiket (Regular, VIP, Early Bird) dan jumlahnya.'],
        ['person-lines-fill', 'Checkout', 'Isi data pemesan, cek total, lalu lanjut pembayaran.'],
        ['credit-card', 'Pembayaran', 'Virtual Account, QRIS, E-Wallet, atau Transfer Bank.'],
        ['patch-check', 'Verifikasi', 'Sistem menerima notifikasi pembayaran dari payment gateway.'],
        ['qr-code', 'Menerima E-Ticket', 'E-ticket ber-QR muncul di akun dan dikirim ke email.'],
    ] ?>
    <div class="row g-3">
        <?php foreach ($steps as $i => [$icon, $name, $desc]): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card step-card">
                    <div class="num"><i class="bi bi-<?= $icon ?>"></i><span><?= $i + 1 ?></span></div>
                    <h6><?= $name ?></h6>
                    <small class="text-muted"><?= $desc ?></small>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section id="bantuan" class="mb-4" style="scroll-margin-top:90px">
    <div class="row g-4 align-items-start">
        <div class="col-lg-4">
            <h3 class="section-title">Bantuan</h3>
            <p class="text-muted">Pertanyaan yang sering ditanyakan. Masih bingung? Hubungi <a href="mailto:<?= esc(setting('Tiketin.supportEmail'), 'attr') ?>"><?= esc(setting('Tiketin.supportEmail')) ?></a>.</p>
        </div>
        <div class="col-lg-8">
            <div class="accordion" id="faq">
                <?php $faq = [
                    ['Berapa lama batas waktu pembayaran?', 'Pesanan berstatus Pending selama ' . (int) setting('Tiketin.bookingTtlMinutes') . ' menit. Lewat dari itu pesanan otomatis Expired dan kuota tiket dikembalikan.'],
                    ['Di mana saya mendapatkan e-ticket?', 'Setelah pembayaran terverifikasi, e-ticket muncul di menu Tiket Saya dan dikirim ke email. Bisa diunduh sebagai PDF.'],
                    ['Apakah satu e-ticket bisa dipakai dua kali?', 'Tidak. Setelah QR di-scan petugas, status tiket berubah menjadi Used dan scan berikutnya ditolak.'],
                    ['Bagaimana jika acara dibatalkan?', 'Admin dapat memproses refund. Status pesanan menjadi Refunded dan e-ticket dibatalkan.'],
                ] ?>
                <?php foreach ($faq as $i => [$q, $a]): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button <?= $i ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>"><?= esc($q) ?></button></h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i ? '' : 'show' ?>" data-bs-parent="#faq"><div class="accordion-body text-muted"><?= esc($a) ?></div></div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
