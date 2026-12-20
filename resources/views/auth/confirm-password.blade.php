@extends('layouts.guest', ['title' => 'Konfirmasi Kata Sandi'])
@section('content')
<p class="kicker">Keamanan akun</p>
<h2>Konfirmasi kata sandi</h2>
<p class="lede">Masukkan kata sandi untuk melanjutkan tindakan sensitif.</p>
<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" required autofocus autocomplete="current-password">@error('password')<span class="error">{{ $message }}</span>@enderror</div>
    <button class="btn btn-primary" type="submit">Konfirmasi</button>
</form>
@endsection
