@extends('layouts.app', ['title' => 'Tambah Anggota'])
@section('content')
<p class="kicker">Admin perpustakaan</p>
<div class="section-head"><div><h1>Tambah anggota</h1><p>Anggota aktif dapat dipilih saat mencatat peminjaman.</p></div></div>
<form class="panel" method="POST" action="{{ route('members.store') }}">
    @csrf
    @include('members._form')
    <div class="form-actions"><a class="btn" href="{{ route('members.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan anggota</button></div>
</form>
@endsection
