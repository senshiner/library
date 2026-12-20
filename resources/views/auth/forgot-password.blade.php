@extends('layouts.guest', ['title' => 'Reset Kata Sandi'])
@section('content')
<p class="kicker">Pemulihan akun</p>
<h2>Lupa kata sandi?</h2>
<p class="lede">Masukkan email akun. Tautan reset akan dikirim bila layanan email aktif.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
    <button class="btn btn-primary" type="submit">Kirim tautan reset</button>
    <a class="text-link" href="{{ route('login') }}">Kembali masuk</a>
</form>
@endsection
