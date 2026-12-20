<article class="book-card">
    <a class="book-cover-link" href="{{ route('books.show', $book) }}" aria-label="Lihat detail {{ $book->title }}">
        <span class="book-cover">
            <img src="{{ $book->cover_url }}" alt="Cover buku {{ $book->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
            <span class="availability {{ $book->available > 0 ? '' : 'is-empty' }}">
                {{ $book->available > 0 ? $book->available.' tersedia' : 'Habis' }}
            </span>
        </span>
    </a>
    <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
    <p class="book-meta">{{ $book->author }}</p>
    <p class="book-meta">{{ $book->category?->name ?? 'Tanpa kategori' }}{{ $book->published_year ? ' · '.$book->published_year : '' }}</p>
    @if($book->available > 0)
        <div class="book-actions">
            <a class="btn btn-sage" href="{{ route('borrows.create', ['book_id' => $book->id]) }}">Pinjam</a>
        </div>
    @endif
</article>
