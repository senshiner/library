@extends('layouts.app', ['title' => 'Profil'])

@section('content')
<p class="kicker">Akun</p>
<div class="section-head">
    <div><h1>Profil</h1><p>Kelola identitas akun dan kata sandi pustakawan.</p></div>
</div>

<section class="panel" aria-labelledby="profile-info">
    <h2 id="profile-info">Informasi akun</h2>
    <form method="POST" action="{{ route('profile.update') }}" style="margin-top:1.4rem">
        @csrf
        @method('PATCH')
        <div class="form-grid">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')<span class="error">{{ $message }}</span>@enderror
                @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <span class="hint">Email belum terverifikasi.</span>
                @endif
            </div>
        </div>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan profil</button></div>
    </form>
</section>

<section class="panel" aria-labelledby="profile-password" style="margin-top:1.2rem">
    <h2 id="profile-password">Ganti kata sandi</h2>
    <form method="POST" action="{{ route('password.update') }}" style="margin-top:1.4rem">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="field">
                <label for="current_password">Kata sandi saat ini</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                @error('current_password', 'updatePassword')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi baru</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
                @error('password', 'updatePassword')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                @error('password_confirmation', 'updatePassword')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Ganti kata sandi</button></div>
    </form>
</section>

<section class="panel" aria-labelledby="profile-delete" style="margin-top:1.2rem">
    <h2 id="profile-delete">Hapus akun</h2>
    <p class="lede">Tindakan ini permanen. Riwayat peminjaman yang terhubung ke akun juga dapat ikut terhapus oleh relasi database.</p>
    <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="Hapus akun ini secara permanen?">
        @csrf
        @method('DELETE')
        <div class="field" style="max-width:460px">
            <label for="delete_password">Konfirmasi kata sandi</label>
            <input id="delete_password" name="password" type="password" required autocomplete="current-password">
            @error('password', 'userDeletion')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="form-actions"><button class="btn btn-danger" type="submit">Hapus akun</button></div>
    </form>
</section>
@endsection
