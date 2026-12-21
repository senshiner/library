@extends('layouts.app', ['title' => 'Profil'])

@section('content')
<p class="kicker">Akun</p>
<div class="section-head">
    <div><h1>Profil</h1><p>Nama dan kata sandi.</p></div>
</div>

<section class="panel panel-slim" aria-labelledby="profile-info">
    <h2 id="profile-info">Nama</h2>
    <form method="POST" action="{{ route('profile.update') }}" style="margin-top:.8rem">
        @csrf
        @method('PATCH')
        <div class="form-grid">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
                <input name="email" type="hidden" value="{{ $user->email }}">
        </div>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan profil</button></div>
    </form>
</section>

<section class="panel panel-slim" aria-labelledby="profile-password" style="margin-top:.8rem">
    <h2 id="profile-password">Ganti kata sandi</h2>
    <form method="POST" action="{{ route('password.update') }}" style="margin-top:.8rem">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="field">
                <label for="current_password">Kata sandi lama</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                @error('current_password', 'updatePassword')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi baru</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
                @error('password', 'updatePassword')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                @error('password_confirmation', 'updatePassword')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Ganti kata sandi</button></div>
    </form>
</section>

<section class="panel panel-slim" aria-labelledby="profile-delete" style="margin-top:.8rem">
    <h2 id="profile-delete">Hapus akun</h2>
    <p class="lede">Permanen, tidak bisa dibatalkan.</p>
    <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="Hapus akun ini secara permanen?">
        @csrf
        @method('DELETE')
        <div class="field" style="max-width:460px">
            <label for="delete_password">Kata sandi</label>
            <input id="delete_password" name="password" type="password" required autocomplete="current-password">
            @error('password', 'userDeletion')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="form-actions"><button class="btn btn-danger" type="submit">Hapus akun</button></div>
    </form>
</section>
@endsection
