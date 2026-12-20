@extends('layouts.app', ['title' => $book->title.' · Katalog'])

@section('content')
<p class="kicker"><a href="{{ route('books.index') }}">Katalog</a> / {{ $book->category?->name ?? 'Tanpa kategori' }}</p>
<section class="detail-grid">
    <div class="detail-cover">
        <img src="{{ $book->cover_url }}" alt="Cover buku {{ $book->title }}" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
    </div>
    <div>
        <span class="status {{ $book->available > 0 ? '' : 'status-danger' }}">
            {{ $book->available > 0 ? 'Bisa dipinjam' : 'Sedang habis' }}
        </span>
        <h1 style="margin-top:1rem">{{ $book->title }}</h1>
        <p class="detail-author">oleh {{ $book->author }}</p>

        @if($book->description)
            <p class="description">{{ $book->description }}</p>
        @else
            <p class="description">Sinopsis belum tersedia pada metadata katalog. Detail edisi di bawah tetap dapat dipakai untuk mengenali buku ini.</p>
        @endif

        <div class="detail-actions">
            @if($book->available > 0)
                <a class="btn btn-primary" href="{{ route('borrows.create', ['book_id' => $book->id]) }}">Pinjam buku ini</a>
            @else
                <button class="btn" type="button" disabled>Semua eksemplar sedang dipinjam</button>
            @endif
            <a class="btn" href="{{ route('books.edit', $book) }}">Edit metadata</a>
            <form method="POST" action="{{ route('books.destroy', $book) }}" data-confirm="Hapus buku ini dari katalog?">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Hapus</button>
            </form>
        </div>

        <dl class="metadata">
            <div><dt>Kategori</dt><dd>{{ $book->category?->name ?? 'Belum dikategorikan' }}</dd></div>
            <div><dt>Ketersediaan</dt><dd>{{ $book->available }} dari {{ $book->quantity }} eksemplar</dd></div>
            <div><dt>Penulis</dt><dd>{{ $book->author }}</dd></div>
            <div><dt>Penerbit</dt><dd>{{ $book->publisher ?: 'Tidak tercantum' }}</dd></div>
            <div><dt>Tahun terbit</dt><dd>{{ $book->published_year ?: 'Tidak tercantum' }}</dd></div>
            <div><dt>ISBN</dt><dd>{{ $book->isbn ?: 'Tidak tercantum' }}</dd></div>
        </dl>

        <p class="source-note">Halaman ini menampilkan metadata dan status eksemplar fisik. Isi ebook tidak disediakan oleh katalog ini.</p>
    </div>
</section>

@if($relatedBooks->isNotEmpty())
<section class="section" aria-labelledby="related-title">
    <div class="section-head">
        <div><p class="kicker">Rak yang sama</p><h2 id="related-title">Buku terkait</h2></div>
        <a class="text-link" href="{{ route('books.index', ['category' => $book->category_id]) }}">Lihat kategori</a>
    </div>
    <div class="book-grid">
        @foreach($relatedBooks as $relatedBook)
            @include('partials.book-card', ['book' => $relatedBook])
        @endforeach
    </div>
</section>
@endif
@endsection
