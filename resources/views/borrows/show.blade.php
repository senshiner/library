@extends('layouts.app', ['title' => 'Detail Pinjaman'])

@section('content')
<p class="kicker">Sirkulasi</p>
<section class="detail-grid">
    <div class="detail-cover"><img src="{{ $borrow->book->cover_url }}" alt="Cover buku {{ $borrow->book->title }}" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'"></div>
    <div>
        <span class="status {{ $borrow->status === 'returned' ? '' : ($borrow->is_overdue ? 'status-danger' : 'status-warning') }}">
            {{ $borrow->status === 'returned' ? 'Dikembalikan' : ($borrow->is_overdue ? 'Terlambat' : 'Sedang dipinjam') }}
        </span>
        <h1 style="margin-top:1rem">{{ $borrow->book->title }}</h1>
        <p class="detail-author">Dipinjam oleh {{ $borrow->member->name }}</p>

        <div class="detail-actions">
            @if($borrow->status !== 'returned')
                <form method="POST" action="{{ route('borrows.return', $borrow) }}" data-confirm="Tandai buku ini sudah dikembalikan?">
                    @csrf
                    <button class="btn btn-primary" type="submit">Kembalikan buku</button>
                </form>
            @endif
            <a class="btn" href="{{ route('books.show', $borrow->book) }}">Detail buku</a>
            <a class="btn" href="{{ route('members.show', $borrow->member) }}">Detail anggota</a>
        </div>

        <dl class="metadata">
            <div><dt>Tanggal pinjam</dt><dd>{{ $borrow->borrow_date->translatedFormat('d M Y') }}</dd></div>
            <div><dt>Jatuh tempo</dt><dd>{{ $borrow->due_date->translatedFormat('d M Y') }}</dd></div>
            <div><dt>Tanggal kembali</dt><dd>{{ $borrow->return_date?->translatedFormat('d M Y') ?? 'Belum kembali' }}</dd></div>
            <div><dt>Dicatat oleh</dt><dd>{{ $borrow->user?->name ?? 'Pengguna lama' }}</dd></div>
            <div><dt>Kategori</dt><dd>{{ $borrow->book->category?->name ?? 'Tanpa kategori' }}</dd></div>
            <div><dt>ISBN</dt><dd>{{ $borrow->book->isbn ?: 'Tidak tercantum' }}</dd></div>
        </dl>

        @if($borrow->notes)
            <h2 style="margin-top:2rem">Catatan</h2>
            <p class="description">{{ $borrow->notes }}</p>
        @endif
    </div>
</section>
@endsection
