@extends('layouts.app', ['title' => 'Catat Pinjaman'])

@section('content')
<p class="kicker">Sirkulasi</p>
<div class="section-head">
    <div><h1>Catat pinjaman</h1><p>Pilih eksemplar yang tersedia dan anggota aktif. Stok berkurang setelah catatan tersimpan.</p></div>
    <a class="btn" href="{{ route('books.index') }}">Cari di katalog</a>
</div>

@if($books->isEmpty() || $members->isEmpty())
    <div class="empty-state">
        <h2>Pinjaman belum bisa dicatat</h2>
        <p>{{ $books->isEmpty() ? 'Tidak ada eksemplar yang tersedia.' : 'Tidak ada anggota aktif yang dapat meminjam.' }}</p>
        <a class="btn btn-primary" href="{{ $books->isEmpty() ? route('books.index') : route('members.create') }}">{{ $books->isEmpty() ? 'Buka katalog' : 'Tambah anggota' }}</a>
    </div>
@else
<form class="panel" method="POST" action="{{ route('borrows.store') }}">
    @csrf
    <div class="form-grid">
        <div class="field field-full">
            <label for="book_id">Buku</label>
            <select id="book_id" name="book_id" required>
                <option value="">Pilih buku yang tersedia</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" @selected((string) old('book_id', $selectedBookId) === (string) $book->id) @disabled($book->available < 1)>
                        {{ $book->title }} · {{ $book->author }} · {{ $book->available }} tersedia
                    </option>
                @endforeach
            </select>
            @error('book_id')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field field-full">
            <label for="member_id">Anggota</label>
            <select id="member_id" name="member_id" required>
                <option value="">Pilih anggota aktif</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected((string) old('member_id') === (string) $member->id)>{{ $member->name }} · {{ $member->email }}</option>
                @endforeach
            </select>
            @error('member_id')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="borrow_date">Tanggal pinjam</label>
            <input id="borrow_date" name="borrow_date" type="date" max="{{ today()->toDateString() }}" value="{{ old('borrow_date', today()->toDateString()) }}" required>
            @error('borrow_date')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="due_date">Jatuh tempo</label>
            <input id="due_date" name="due_date" type="date" value="{{ old('due_date', today()->addDays(14)->toDateString()) }}" required>
            @error('due_date')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field field-full">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" maxlength="1000">{{ old('notes') }}</textarea>
            @error('notes')<span class="error">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="form-actions">
        <a class="btn" href="{{ route('borrows.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">Simpan pinjaman</button>
    </div>
</form>
@endif
@endsection
