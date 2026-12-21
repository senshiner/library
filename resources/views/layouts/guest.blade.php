<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk Perpustakaan Digital' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Perpustakaan Digital, beranda">
            <span class="brand-mark" aria-hidden="true">P</span>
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
        <p class="lede">Jelajahi rak kategori, cek ketersediaan eksemplar, lalu catat peminjaman dari satu tempat.</p>
    </section>
    <section class="panel auth-card">
        @include('partials.flash')
        @yield('content')
    </section>
</main>
<nav class="mobile-nav" aria-label="Navigasi mobile">
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ route('register') }}">Daftar</a>
    <a href="{{ route('password.request') }}">Reset</a>
</nav>
</body>
</html>
