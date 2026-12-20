@extends('layouts.app', ['title' => 'Pinjaman Perpustakaan'])

@section('content')
<p class="kicker">Sirkulasi</p>
<div class="section-head">
    <div><h1>Pinjaman</h1><p>Pantau eksemplar yang sedang keluar, jatuh tempo, terlambat, dan sudah kembali.</p></div>
    <a class="btn btn-primary" href="{{ route('borrows.create') }}">Catat pinjaman</a>
</div>

<form class="filters" method="GET" action="{{ route('borrows.index') }}" role="search" style="grid-template-columns:minmax(220px,1fr) minmax(170px,.4fr) auto">
    <div class="field">
        <label for="search">Pencarian</label>
        <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Judul, penulis, ISBN, anggota">
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="all" @selected($status === 'all')>Semua status</option>
            <option value="active" @selected($status === 'active')>Sedang dipinjam</option>
            <option value="overdue" @selected($status === 'overdue')>Terlambat</option>
            <option value="returned" @selected($status === 'returned')>Sudah kembali</option>
        </select>
    </div>
    <button class="btn btn-dark" type="submit">Terapkan</button>
</form>

<div class="result-line"><span>{{ $borrows->total() }} catatan ditemukan</span></div>

@if($borrows->isEmpty())
    <div class="empty-state">
        <h2>Tidak ada pinjaman yang cocok</h2>
        <p>Ubah pencarian atau status untuk melihat catatan lain.</p>
        <a class="btn btn-primary" href="{{ route('borrows.index') }}">Lihat semua pinjaman</a>
    </div>
@else
    <div class="list-stack">
        @foreach($borrows as $borrow)
            <article class="list-card">
                <img class="list-cover" src="{{ $borrow->book->cover_url }}" alt="Cover buku {{ $borrow->book->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
                <div>
                    <h3><a href="{{ route('borrows.show', $borrow) }}">{{ $borrow->book->title }}</a></h3>
                    <p>{{ $borrow->member->name }} · pinjam {{ $borrow->borrow_date->translatedFormat('d M Y') }}</p>
                    <p>Jatuh tempo {{ $borrow->due_date->translatedFormat('d M Y') }}{{ $borrow->return_date ? ' · kembali '.$borrow->return_date->translatedFormat('d M Y') : '' }}</p>
                </div>
                <div class="list-actions">
                    <span class="status {{ $borrow->status === 'returned' ? '' : ($borrow->is_overdue ? 'status-danger' : 'status-warning') }}">
                        {{ $borrow->status === 'returned' ? 'Dikembalikan' : ($borrow->is_overdue ? 'Terlambat' : 'Dipinjam') }}
                    </span>
                    @if($borrow->status !== 'returned')
                        <form method="POST" action="{{ route('borrows.return', $borrow) }}" data-confirm="Tandai buku ini sudah dikembalikan?">
                            @csrf
                            <button class="btn btn-sage" type="submit">Kembalikan</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    @include('partials.pagination', ['paginator' => $borrows])
@endif
@endsection
