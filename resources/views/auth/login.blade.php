@extends('layouts.guest', ['title' => 'Masuk Perpustakaan Digital'])
@section('content')
<p class="kicker">Akun pustakawan</p>
<h2>Masuk</h2>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        @error('password')<span class="error">{{ $message }}</span>@enderror
    </div>
    <label class="checkbox" for="remember">
        <input id="remember" name="remember" type="checkbox" value="1">
        Ingat saya
    </label>
    <button class="btn btn-primary" type="submit">Masuk ke katalog</button>
    <div class="auth-links">
        <a class="text-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        <a class="text-link" href="{{ route('register') }}">Buat akun</a>
    </div>
</form>
@endsection
