<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">P</span><span>Perpustakaan<small>Katalog digital</small></span></a>
        <nav class="desktop-nav" aria-label="Navigasi akun">
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        </nav>
    </div>
</header>
<main id="main" class="page-shell">
    <section class="hero">
        <div class="hero-grid">
            <div>
                <p class="kicker">Katalog perpustakaan</p>
                <h1>Rak buku, tanpa antre di meja katalog.</h1>
                <p class="lede">Lihat cover, metadata, kategori, dan ketersediaan eksemplar sebelum mencatat peminjaman.</p>
                <div class="detail-actions">
                    <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke katalog</a>
                    <a class="btn" href="{{ route('register') }}">Buat akun</a>
                </div>
            </div>
            <aside class="hero-panel">
                <p class="kicker">Koleksi demo</p>
                <h2>{{ number_format($totalBooks) }} judul</h2>
                <p>Metadata Indonesia dari Buku Indonesia API, dilengkapi koleksi lokal dan cover Open Library.</p>
            </aside>
        </div>
    </section>

    <section class="section" aria-labelledby="welcome-books">
        <div class="section-head">
            <div><p class="kicker">Cuplikan rak</p><h2 id="welcome-books">Dari katalog</h2></div>
        </div>
        <div class="book-grid">
            @foreach($featuredBooks as $book)
                <article class="book-card">
                    <span class="book-cover">
                        <img src="{{ $book->cover_url }}" alt="Cover buku {{ $book->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
                        <span class="availability {{ $book->available > 0 ? '' : 'is-empty' }}">{{ $book->available > 0 ? $book->available.' tersedia' : 'Habis' }}</span>
                    </span>
                    <h3>{{ $book->title }}</h3>
                    <p class="book-meta">{{ $book->author }}</p>
                    <p class="book-meta">{{ $book->category?->name }}</p>
                </article>
            @endforeach
        </div>
    </section>
</main>
<nav class="mobile-nav" aria-label="Navigasi mobile">
    <a href="{{ route('home') }}" aria-current="page">Beranda</a>
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ route('register') }}">Daftar</a>
    <a href="{{ route('password.request') }}">Reset</a>
</nav>
</body>
</html>
