@extends('layouts.app', ['title' => 'Tambah Buku'])

@section('content')
<p class="kicker">Admin katalog</p>
<div class="section-head">
    <div><h1>Tambah buku</h1><p>Isi dari ISBN atau manual.</p></div>
    <a class="btn" href="{{ route('books.index') }}">Kembali ke katalog</a>
</div>
<form class="panel" method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
    @csrf
    @include('books._form')
    <div class="form-actions">
        <a class="btn" href="{{ route('books.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">Simpan buku</button>
    </div>
</form>
@endsection
