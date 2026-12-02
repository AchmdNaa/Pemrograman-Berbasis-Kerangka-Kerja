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
<?php $role = session('role'); ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-tk mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-ticket-perforated text-accent"></i> TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('events') ?>">Event</a></li>
                <?php if ($role === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/bookings') ?>">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a></li>
                <?php endif ?>
                <?php if (in_array($role, ['admin', 'organizer'], true)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Event &amp; Tiket</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= site_url('admin/events') ?>">Kelola Event</a></li>
                            <?php if ($role === 'admin'): ?><li><a class="dropdown-item" href="<?= site_url('admin/categories') ?>">Kategori Event</a></li><?php endif ?>
                            <li><a class="dropdown-item" href="<?= site_url('admin/etickets') ?>">Data E-Ticket</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Transaksi</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= site_url('admin/bookings') ?>">Booking</a></li>
                            <li><a class="dropdown-item" href="<?= site_url('admin/payments') ?>">Pembayaran</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/reports') ?>">Laporan</a></li>
                <?php endif ?>
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/users') ?>">Pengguna</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/settings') ?>">Pengaturan</a></li>
                <?php endif ?>
                <?php if (in_array($role, ['admin', 'organizer', 'officer'], true)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('officer/checkin') ?>">Check-in</a></li>
                <?php endif ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (session('user_id')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('profile') ?>"><i class="bi bi-person-circle"></i> <?= esc(session('user_name')) ?> <small class="text-white-50">(<?= esc($role) ?>)</small></a></li>
                    <li class="nav-item">
                        <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-light mt-1">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Login</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-warning mt-1" href="<?= site_url('register') ?>">Daftar</a></li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container pb-5">
    <?= view('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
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
<?= $this->renderSection('scripts') ?>
</body>
</html>
