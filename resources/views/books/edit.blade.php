@extends('layouts.app', ['title' => 'Edit '.$book->title])

@section('content')
<p class="kicker">Admin katalog</p>
<div class="section-head">
    <div><h1>Edit buku</h1><p>Perbarui metadata dan stok tanpa mengubah riwayat peminjaman.</p></div>
    <a class="btn" href="{{ route('books.show', $book) }}">Lihat detail</a>
</div>
<form class="panel" method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('books._form')
    <div class="form-actions">
        <a class="btn" href="{{ route('books.show', $book) }}">Batal</a>
        <button class="btn btn-primary" type="submit">Simpan perubahan</button>
    </div>
</form>
@endsection
