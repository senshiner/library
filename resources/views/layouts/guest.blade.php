<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk Perpustakaan Digital' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Perpustakaan Digital, beranda">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 48 48" role="img"><path d="M10 8h17a9 9 0 0 1 0 18H18v14H10z" fill="#fffdf8" stroke="#2b2721" stroke-width="3" stroke-linejoin="round"/><path d="M18 14v26M18 20h8" stroke="#2b2721" stroke-width="3" stroke-linecap="round"/><path d="M31 8v12l-4-3-4 3V8z" fill="#c96f5e" stroke="#2b2721" stroke-width="2.5" stroke-linejoin="round"/></svg></span>
            <span>Perpustakaan<small>Katalog digital</small></span>
        </a>
        <nav class="desktop-nav" aria-label="Navigasi akun">
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        </nav>
    </div>
</header>
<main id="main" class="auth-shell">
    <section>
        <p class="kicker">Katalog perpustakaan</p>
        <h1>Temukan buku berikutnya.</h1>
        <p class="lede">Katalog dan pinjaman buku.</p>
    </section>
    <section class="panel auth-card">
        @include('partials.flash')
        @yield('content')
    </section>
</main>
</body>
</html>
