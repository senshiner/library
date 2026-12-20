@extends('layouts.app', ['title' => 'Beranda Perpustakaan Digital'])

@section('content')
<section class="hero">
    <div class="hero-grid">
        <div>
            <p class="kicker">Katalog digital</p>
            <h1>Mau baca apa hari ini?</h1>
            <p class="lede">Cari berdasarkan judul, penulis, penerbit, atau ISBN. Status eksemplar terlihat langsung pada setiap cover.</p>
            <form class="search-form" method="GET" action="{{ route('books.index') }}" role="search">
                <label class="sr-only" for="dashboard-search">Cari buku</label>
                <input id="dashboard-search" type="search" name="search" placeholder="Cari judul, penulis, atau ISBN" autocomplete="off">
                <button class="btn btn-primary" type="submit">Cari buku</button>
            </form>
        </div>
        <aside class="hero-panel" aria-label="Ringkasan katalog">
            <p class="kicker">Rak hari ini</p>
            <h2>{{ number_format($stats['totalBooks']) }} judul</h2>
            <p>{{ number_format($stats['availableCopies']) }} eksemplar siap dipinjam dari katalog perpustakaan.</p>
            <a class="btn btn-primary" href="{{ route('books.index', ['availability' => 'available']) }}">Lihat yang tersedia</a>
        </aside>
    </div>
</section>

<section class="stats-strip" aria-label="Ringkasan perpustakaan">
    <div class="stat"><strong>{{ $stats['totalBooks'] }}</strong><span>Judul buku</span></div>
    <div class="stat"><strong>{{ $stats['availableCopies'] }}</strong><span>Eksemplar tersedia</span></div>
    <div class="stat"><strong>{{ $stats['activeBorrows'] }}</strong><span>Pinjaman aktif</span></div>
    <div class="stat"><strong>{{ $stats['overdueBorrows'] }}</strong><span>Terlambat</span></div>
    <div class="stat"><strong>{{ $stats['totalMembers'] }}</strong><span>Anggota aktif</span></div>
</section>

<section class="section" aria-labelledby="featured-title">
    <div class="section-head">
        <div>
            <p class="kicker">Pilihan rak</p>
            <h2 id="featured-title">Buku unggulan</h2>
            <p>Diurutkan dari riwayat peminjaman dan ketersediaan eksemplar.</p>
        </div>
        <a class="text-link" href="{{ route('books.index') }}">Buka katalog</a>
    </div>
    @if($featuredBooks->isEmpty())
        <div class="empty-state">
            <h3>Katalog masih kosong</h3>
            <p>Tambahkan buku pertama dari ISBN atau isi metadata secara manual.</p>
            <a class="btn btn-primary" href="{{ route('books.create') }}">Tambah buku</a>
        </div>
    @else
        <div class="book-grid">
            @foreach($featuredBooks as $book)
                @include('partials.book-card', ['book' => $book])
            @endforeach
        </div>
    @endif
</section>

<section class="section" aria-labelledby="shelves-title">
    <div class="section-head">
        <div>
            <p class="kicker">Jelajahi</p>
            <h2 id="shelves-title">Rak kategori</h2>
            <p>Geser setiap rak, atau buka kategori untuk melihat seluruh isinya.</p>
        </div>
    </div>
    @forelse($shelves as $shelf)
        <section class="shelf" aria-labelledby="shelf-{{ $shelf->id }}">
            <div class="shelf-head">
                <h3 id="shelf-{{ $shelf->id }}">{{ $shelf->name }}</h3>
                <span>{{ $shelf->books_count }} judul · <a class="text-link" href="{{ route('books.index', ['category' => $shelf->id]) }}">Lihat semua</a></span>
            </div>
            <div class="book-row">
                @foreach($shelf->books as $book)
                    @include('partials.book-card', ['book' => $book])
                @endforeach
            </div>
        </section>
    @empty
        <div class="empty-state"><h3>Belum ada rak kategori</h3><p>Kategori akan muncul setelah katalog terisi.</p></div>
    @endforelse
</section>

<section class="section" aria-labelledby="newest-title">
    <div class="section-head">
        <div>
            <p class="kicker">Terbit terbaru</p>
            <h2 id="newest-title">Baru di katalog</h2>
        </div>
        <a class="text-link" href="{{ route('books.index', ['sort' => 'newest']) }}">Urutkan terbaru</a>
    </div>
    <div class="book-grid">
        @foreach($newestBooks as $book)
            @include('partials.book-card', ['book' => $book])
        @endforeach
    </div>
</section>

<section class="section" aria-labelledby="loans-title">
    <div class="section-head">
        <div>
            <p class="kicker">Sirkulasi</p>
            <h2 id="loans-title">Pinjaman yang perlu diperhatikan</h2>
        </div>
        <a class="text-link" href="{{ route('borrows.index') }}">Semua pinjaman</a>
    </div>
    @if($recentBorrows->isEmpty())
        <div class="empty-state"><h3>Tidak ada pinjaman aktif</h3><p>Semua eksemplar sedang berada di rak.</p></div>
    @else
        <div class="list-stack">
            @foreach($recentBorrows as $borrow)
                <article class="list-card">
                    <img class="list-cover" src="{{ $borrow->book->cover_url }}" alt="Cover buku {{ $borrow->book->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
                    <div>
                        <h3><a href="{{ route('borrows.show', $borrow) }}">{{ $borrow->book->title }}</a></h3>
                        <p>{{ $borrow->member->name }} · jatuh tempo {{ $borrow->due_date->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="status {{ $borrow->is_overdue ? 'status-danger' : 'status-warning' }}">{{ $borrow->is_overdue ? 'Terlambat' : 'Dipinjam' }}</span>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
