<?php helper(['setting', 'url', 'tiketin']); // layout juga dipakai halaman 403 dari filter, sebelum controller memuat helper ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? setting('Tiketin.appName')) ?></title>
    <link href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap5.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/inter/inter.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body>
<?php $role = session('role'); $path = trim(uri_string(), '/'); ?>
<nav class="navbar navbar-expand-lg navbar-light navbar-tk sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>"><span class="brand-icon"><i class="bi bi-ticket-perforated-fill"></i></span>TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link <?= $path === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($path, 'events') ? 'active' : '' ?>" href="<?= site_url('events') ?>">Event</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kategori</a>
                    <ul class="dropdown-menu">
                        <?php foreach (nav_categories() as $c): ?>
                            <li><a class="dropdown-item" href="<?= site_url('events?category=' . (int) $c['id']) ?>"><i class="bi bi-<?= category_icon($c['category_name']) ?> me-2 text-tk"></i><?= esc($c['category_name']) ?></a></li>
                        <?php endforeach ?>
                    </ul>
                </li>
                <?php if (! in_array($role, ['admin', 'organizer', 'officer'], true)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>#cara-beli">Cara Beli</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>#bantuan">Bantuan</a></li>
                <?php endif ?>
                <?php if ($role === 'customer'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= str_starts_with($path, 'customer') ? 'active' : '' ?>" href="#" data-bs-toggle="dropdown">Akun Saya</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= site_url('customer/dashboard') ?>">Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= site_url('customer/bookings') ?>">Pesanan</a></li>
                            <li><a class="dropdown-item" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a></li>
                        </ul>
                    </li>
                <?php endif ?>
                <?php if (in_array($role, ['admin', 'organizer'], true)): ?>
                    <li class="nav-item"><a class="nav-link <?= $path === 'admin/dashboard' ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kelola</a>
                        <ul class="dropdown-menu">
                            <li><h6 class="dropdown-header">Event &amp; Tiket</h6></li>
                            <li><a class="dropdown-item" href="<?= site_url('admin/events') ?>">Kelola Event</a></li>
                            <?php if ($role === 'admin'): ?><li><a class="dropdown-item" href="<?= site_url('admin/categories') ?>">Kategori Event</a></li><?php endif ?>
                            <li><a class="dropdown-item" href="<?= site_url('admin/etickets') ?>">Data E-Ticket</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Transaksi</h6></li>
                            <li><a class="dropdown-item" href="<?= site_url('admin/bookings') ?>">Booking</a></li>
                            <li><a class="dropdown-item" href="<?= site_url('admin/payments') ?>">Pembayaran</a></li>
                            <li><a class="dropdown-item" href="<?= site_url('admin/reports') ?>">Laporan</a></li>
                            <?php if ($role === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header">Sistem</h6></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/users') ?>">Pengguna</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('admin/settings') ?>">Pengaturan</a></li>
                            <?php endif ?>
                        </ul>
                    </li>
                <?php endif ?>
                <?php if (in_array($role, ['admin', 'organizer', 'officer'], true)): ?>
                    <li class="nav-item"><a class="nav-link <?= str_starts_with($path, 'officer') ? 'active' : '' ?>" href="<?= site_url('officer/checkin') ?>">Check-in</a></li>
                <?php endif ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a class="icon-btn px-2" href="<?= site_url('events') ?>" aria-label="Cari event"><i class="bi bi-search"></i></a>
                <?php if (session('user_id')): ?>
                    <a class="btn btn-sm btn-outline-tk" href="<?= site_url('profile') ?>"><i class="bi bi-person-circle"></i> <?= esc(session('user_name')) ?> <small class="text-muted">(<?= esc($role) ?>)</small></a>
                    <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-tk">Logout</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-outline-tk px-3" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="btn btn-tk px-3" href="<?= site_url('register') ?>">Daftar</a>
                <?php endif ?>
            </div>
        </div>
    </div>
</nav>
<?= $this->renderSection('hero') ?>
<main class="container py-4">
    <?= view('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="footer-tk py-4 mt-4">
    <div class="container d-flex flex-wrap justify-content-between gap-2 small">
        <span><strong class="text-white">TIKETIN</strong> &middot; Platform tiket event online &middot; &copy; <?= date('Y') ?></span>
        <span>Butuh bantuan? <a href="mailto:<?= esc(setting('Tiketin.supportEmail'), 'attr') ?>"><?= esc(setting('Tiketin.supportEmail')) ?></a></span>
    </div>
</footer>
<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/datatables/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap5.min.js') ?>"></script>
<script>
    // DataTables (PRD 7.2): pencarian, sorting, paging di tabel admin
    document.querySelectorAll('table.datatable').forEach(t => new DataTable(t, {
        pageLength: 10,
        order: [],
        language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: '_START_-_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Tidak ada data',
                    paginate: { previous: '‹', next: '›' } }
    }));
</script>
<script>
    // Tombol hati di kartu event: favorit disimpan di localStorage browser (tidak dikirim ke server)
    (function () {
        const key = 'tiketin_fav';
        const favs = new Set(JSON.parse(localStorage.getItem(key) || '[]'));
        document.querySelectorAll('[data-fav]').forEach(btn => {
            const id = btn.dataset.fav, icon = btn.querySelector('i');
            const paint = () => icon.className = favs.has(id) ? 'bi bi-heart-fill' : 'bi bi-heart';
            paint();
            btn.addEventListener('click', e => {
                e.preventDefault(); e.stopPropagation();
                favs.has(id) ? favs.delete(id) : favs.add(id);
                localStorage.setItem(key, JSON.stringify([...favs]));
                paint();
            });
        });
    })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
