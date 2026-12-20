@extends('layouts.app', ['title' => 'Anggota Perpustakaan'])

@section('content')
<p class="kicker">Admin perpustakaan</p>
<div class="section-head">
    <div><h1>Anggota</h1><p>Kelola anggota yang dapat meminjam eksemplar dari katalog.</p></div>
    <a class="btn btn-primary" href="{{ route('members.create') }}">Tambah anggota</a>
</div>

<form class="filters" method="GET" action="{{ route('members.index') }}" role="search" style="grid-template-columns:minmax(220px,1fr) minmax(160px,.4fr) auto">
    <div class="field">
        <label for="search">Pencarian</label>
        <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Nama, email, atau telepon">
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="all" @selected($status === 'all')>Semua status</option>
            <option value="active" @selected($status === 'active')>Aktif</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
    </div>
    <button class="btn btn-dark" type="submit">Terapkan</button>
</form>

<div class="result-line"><span>{{ $members->total() }} anggota ditemukan</span></div>

@if($members->isEmpty())
    <div class="empty-state"><h2>Anggota tidak ditemukan</h2><p>Coba kata kunci atau status lain.</p></div>
@else
    <div class="list-stack">
        @foreach($members as $member)
            <article class="list-card no-cover">
                <div>
                    <h3><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></h3>
                    <p>{{ $member->email }}{{ $member->phone ? ' · '.$member->phone : '' }}</p>
                    <p>{{ $member->active_borrows_count }} pinjaman aktif · bergabung {{ $member->join_date->translatedFormat('d M Y') }}</p>
                </div>
                <div class="list-actions">
                    <span class="status {{ $member->status === 'active' ? '' : 'status-muted' }}">{{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                    <a class="btn" href="{{ route('members.edit', $member) }}">Edit</a>
                </div>
            </article>
        @endforeach
    </div>
    @include('partials.pagination', ['paginator' => $members])
@endif
@endsection
