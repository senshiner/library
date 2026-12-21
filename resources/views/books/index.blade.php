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

    <form method="GET" action="{{ route('books.index') }}" role="search">
        <div class="search-row">
            <label class="sr-only" for="search">Cari buku</label>
            <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Cari judul, penulis, ISBN">
            <button class="btn btn-dark btn-slim" type="submit">Cari</button>
            <button class="btn btn-slim" type="button" data-filter-toggle aria-expanded="false" aria-controls="filter-panel">Filter</button>
        </div>
        <div class="chip-row" aria-label="Kategori">
            <a class="chip {{ !$categoryId ? 'chip-active' : '' }}" href="{{ route('books.index', array_filter(['search' => $search, 'availability' => $availability !== 'all' ? $availability : null, 'sort' => $sort !== 'title' ? $sort : null])) }}">Semua</a>
            @foreach($categories as $category)
                <a class="chip {{ (string) $categoryId === (string) $category->id ? 'chip-active' : '' }}" href="{{ route('books.index', array_filter(['search' => $search, 'category' => $category->id, 'availability' => $availability !== 'all' ? $availability : null, 'sort' => $sort !== 'title' ? $sort : null])) }}">{{ $category->name }}</a>
            @endforeach
        </div>
        <div class="filter-panel" id="filter-panel" hidden>
            <div class="field">
                <label for="availability">Ketersediaan</label>
                <select id="availability" name="availability">
                    <option value="all" @selected($availability === 'all')>Semua</option>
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
            <input type="hidden" name="category" value="{{ $categoryId }}">
            <button class="btn btn-dark btn-slim" type="submit">Terapkan</button>
        </div>
    </form>

    <div class="result-line" aria-live="polite">
        <span><strong>{{ $books->total() }}</strong> judul</span>
        @if($search !== '')<a class="chip chip-active" href="{{ route('books.index', array_filter(['category' => $categoryId, 'availability' => $availability !== 'all' ? $availability : null, 'sort' => $sort !== 'title' ? $sort : null])) }}">{{ $search }} ×</a>@endif
        @if($availability !== 'all')<a class="chip chip-active" href="{{ route('books.index', array_filter(['search' => $search, 'category' => $categoryId, 'sort' => $sort !== 'title' ? $sort : null])) }}">{{ $availability === 'available' ? 'Bisa dipinjam' : 'Sedang habis' }} ×</a>@endif
        @if($sort !== 'title')<a class="chip chip-active" href="{{ route('books.index', array_filter(['search' => $search, 'category' => $categoryId, 'availability' => $availability !== 'all' ? $availability : null])) }}">Urutan ×</a>@endif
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
