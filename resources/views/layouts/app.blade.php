<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Perpustakaan Digital' }}</title>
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
        <a class="brand" href="{{ route('dashboard') }}" aria-label="Perpustakaan Digital, beranda">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 48 48" role="img"><path d="M10 8h17a9 9 0 0 1 0 18H18v14H10z" fill="#fffdf8" stroke="#2b2721" stroke-width="3" stroke-linejoin="round"/><path d="M18 14v26M18 20h8" stroke="#2b2721" stroke-width="3" stroke-linecap="round"/><path d="M31 8v12l-4-3-4 3V8z" fill="#c96f5e" stroke="#2b2721" stroke-width="2.5" stroke-linejoin="round"/></svg></span>
            <span>Perpustakaan<small>Katalog digital</small></span>
        </a>
        <nav class="desktop-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('books.index') }}" @if(request()->routeIs('books.*')) aria-current="page" @endif>Katalog</a>
            <a href="{{ route('borrows.index') }}" @if(request()->routeIs('borrows.*')) aria-current="page" @endif>Pinjaman</a>
            <a href="{{ route('members.index') }}" @if(request()->routeIs('members.*')) aria-current="page" @endif>Anggota</a>
            <a href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
    </div>
</header>

<main id="main" class="page-shell">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="footer">
    <div class="footer-inner">
<span>Perpustakaan · katalog dan pinjaman buku</span>
    </div>
</footer>

<nav class="mobile-nav" aria-label="Navigasi mobile">
    <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Beranda</a>
    <a href="{{ route('books.index') }}" @if(request()->routeIs('books.*')) aria-current="page" @endif>Katalog</a>
    <a href="{{ route('borrows.index') }}" @if(request()->routeIs('borrows.*')) aria-current="page" @endif>Pinjaman</a>
    <a href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>Profil</a>
</nav>
</body>
</html>
