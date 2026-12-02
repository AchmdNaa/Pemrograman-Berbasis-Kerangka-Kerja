<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Design system PRD 9.1 */
        :root { --tk-primary:#123B72; --tk-secondary:#2563EB; --tk-accent:#F59E0B; --tk-bg:#F1F5F9; }
        body { font-family: 'Inter', sans-serif; background: var(--tk-bg); }
        .navbar-tk { background: var(--tk-primary); }
        .btn-tk { background: var(--tk-secondary); color:#fff; } .btn-tk:hover { background: var(--tk-primary); color:#fff; }
        .text-accent { color: var(--tk-accent); }
        .hero { background: linear-gradient(135deg, var(--tk-primary), var(--tk-secondary)); color:#fff; border-radius: 1rem; }
        .card { border: 0; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .poster { height: 180px; object-fit: cover; background:#cbd5e1; }
    </style>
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
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/bookings') ?>">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a></li>
                <?php endif ?>
                <?php if (in_array($role, ['admin', 'organizer'], true)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/events') ?>">Kelola Event</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/bookings') ?>">Booking</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/payments') ?>">Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/reports') ?>">Laporan</a></li>
                <?php endif ?>
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/users') ?>">Pengguna</a></li>
                <?php endif ?>
                <?php if (in_array($role, ['admin', 'organizer', 'officer'], true)): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('officer/checkin') ?>">Check-in</a></li>
                <?php endif ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (session('user_id')): ?>
                    <li class="nav-item"><span class="nav-link text-white-50"><?= esc(session('user_name')) ?> (<?= esc($role) ?>)</span></li>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
