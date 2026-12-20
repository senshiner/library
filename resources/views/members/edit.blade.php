@extends('layouts.app', ['title' => 'Edit Anggota'])
@section('content')
<p class="kicker">Admin perpustakaan</p>
<div class="section-head"><div><h1>Edit anggota</h1><p>{{ $member->name }}</p></div></div>
<form class="panel" method="POST" action="{{ route('members.update', $member) }}">
    @csrf
    @method('PUT')
    @include('members._form')
    <div class="form-actions"><a class="btn" href="{{ route('members.show', $member) }}">Batal</a><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
</form>
@endsection
