@extends('layouts.app', ['title' => 'Katalog Buku'])

@section('content')
<section>
    <p class="kicker">Katalog</p>
    <div class="section-head">
        <div>
            <h1>Katalog</h1>
            <p>Cari dan filter buku.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('books.create') }}">Tambah buku</a>
    </div>

    <form class="filters filters-slim" method="GET" action="{{ route('books.index') }}" role="search">
        <div class="field">
            <label for="search">Pencarian</label>
            <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Judul, penulis, penerbit, ISBN">
        </div>
        <div class="field">
            <label for="category">Kategori</label>
            <select id="category" name="category">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }} ({{ $category->books_count }})</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="availability">Ketersediaan</label>
            <select id="availability" name="availability">
                <option value="all" @selected($availability === 'all')>Semua status</option>
                <option value="available" @selected($availability === 'available')>Bisa dipinjam</option>
                <option value="unavailable" @selected($availability === 'unavailable')>Sedang habis</option>
            </select>
        </div>
        <div class="field">
            <label for="sort">Urutkan</label>
            <select id="sort" name="sort">
                <option value="title" @selected($sort === 'title')>Judul A-Z</option>
                <option value="author" @selected($sort === 'author')>Penulis A-Z</option>
                <option value="newest" @selected($sort === 'newest')>Terbit terbaru</option>
                <option value="oldest" @selected($sort === 'oldest')>Terbit terlama</option>
                <option value="available" @selected($sort === 'available')>Stok terbanyak</option>
            </select>
        </div>
        <button class="btn btn-dark" type="submit">Terapkan</button>
    </form>

    <div class="result-line" aria-live="polite">
        <span>{{ $books->total() }} judul ditemukan</span>
        @if($search !== '' || $categoryId || $availability !== 'all' || $sort !== 'title')
            <a class="text-link" href="{{ route('books.index') }}">Reset filter</a>
        @endif
    </div>

    @if($books->isEmpty())
        <div class="empty-state">
            <h2>Tidak ada buku yang cocok</h2>
            <p>Coba kata kunci lain.</p>
            <a class="btn btn-primary" href="{{ route('books.index') }}">Lihat semua</a>
        </div>
    @else
        <div class="book-grid">
            @foreach($books as $book)
                @include('partials.book-card', ['book' => $book])
            @endforeach
        </div>
        @include('partials.pagination', ['paginator' => $books])
    @endif
</section>
@endsection
