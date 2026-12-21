@extends('layouts.app', ['title' => 'Profil'])

@section('content')
<div class="profile-head">
    <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
    <h1>{{ $user->name }}</h1>
</div>

<nav class="menu-list" aria-label="Menu profil">
    <details class="menu-item">
        <summary>Edit nama</summary>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
            <input name="email" type="hidden" value="{{ $user->email }}">
            <div class="form-actions"><button class="btn btn-primary btn-slim" type="submit">Simpan</button></div>
        </form>
    </details>

    <details class="menu-item">
        <summary>Ganti kata sandi</summary>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')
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
            <div class="form-actions"><button class="btn btn-primary btn-slim" type="submit">Ganti</button></div>
        </form>
    </details>

    <details class="menu-item">
        <summary>Hapus akun</summary>
        <p class="hint">Permanen, tidak bisa dibatalkan.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="Hapus akun ini secara permanen?">
            @csrf
            @method('DELETE')
            <div class="field">
                <label for="delete_password">Kata sandi</label>
                <input id="delete_password" name="password" type="password" required autocomplete="current-password">
                @error('password', 'userDeletion')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="form-actions"><button class="btn btn-danger btn-slim" type="submit">Hapus akun</button></div>
        </form>
    </details>

    <form method="POST" action="{{ route('logout') }}" class="menu-item menu-form">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</nav>
@endsection
