@extends('layouts.guest', ['title' => 'Verifikasi Email'])
@section('content')
<p class="kicker">Verifikasi email</p>
<h2>Periksa kotak masuk</h2>
<p class="lede">Tautan verifikasi sudah dikirim ke email akun. Bila belum tiba, kirim ulang dari tombol di bawah.</p>
<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button class="btn btn-primary" type="submit">Kirim ulang verifikasi</button>
</form>
<form method="POST" action="{{ route('logout') }}" style="margin-top:1rem">
    @csrf
    <button class="btn" type="submit">Keluar</button>
</form>
@endsection
