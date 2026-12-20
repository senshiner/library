@extends('layouts.guest', ['title' => 'Buat Kata Sandi Baru'])
@section('content')
<p class="kicker">Pemulihan akun</p>
<h2>Kata sandi baru</h2>
<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password">Kata sandi baru</label><input id="password" name="password" type="password" required autocomplete="new-password">@error('password')<span class="error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">@error('password_confirmation')<span class="error">{{ $message }}</span>@enderror</div>
    <button class="btn btn-primary" type="submit">Simpan kata sandi</button>
</form>
@endsection
