@extends('layouts.guest', ['title' => 'Daftar Perpustakaan Digital'])
@section('content')
<p class="kicker">Akun baru</p>
<h2>Daftar</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="field"><label for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" required autocomplete="new-password">@error('password')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">@error('password_confirmation')<span class="error">{{ $message }}</span>@enderror</div>
    <button class="btn btn-primary" type="submit">Buat akun</button>
    <div class="auth-links"><span>Sudah punya akun?</span><a class="text-link" href="{{ route('login') }}">Masuk</a></div>
</form>
@endsection
