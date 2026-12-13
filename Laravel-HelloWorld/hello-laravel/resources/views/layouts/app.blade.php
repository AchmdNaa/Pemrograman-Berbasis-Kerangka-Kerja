<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hello Laravel')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: #f4f6fb; color: #1f2937; }
        header { background: #ef3b2d; color: #fff; padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; text-decoration: none; margin-left: 18px; font-weight: 500; }
        main { max-width: 760px; margin: 48px auto; padding: 0 24px; }
        .card { background: #fff; border-radius: 14px; padding: 36px; box-shadow: 0 6px 24px rgba(15, 23, 42, .08); }
        h1 { margin-top: 0; font-size: 2.3rem; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
        td:first-child { color: #64748b; width: 38%; }
        footer { text-align: center; color: #94a3b8; font-size: .85rem; margin: 32px 0; }
    </style>
</head>
<body>
<header>
    <strong>Hello Laravel · PBKK D</strong>
    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('hello') }}">/hello</a>
        <a href="{{ route('hello.sapa', 'Najwa') }}">/hello/Najwa</a>
        <a href="/hello-text">/hello-text</a>
    </nav>
</header>
<main>
    @yield('content')
</main>
<footer>Achmad Najwa Ma'ruf · 5025231265 · Pemrograman Berbasis Kerangka Kerja D 2026</footer>
</body>
</html>
