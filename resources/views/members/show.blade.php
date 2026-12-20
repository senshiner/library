@extends('layouts.app', ['title' => $member->name.' · Anggota'])
@section('content')
<p class="kicker">Anggota</p>
<div class="section-head">
    <div>
        <h1>{{ $member->name }}</h1>
        <p>{{ $member->email }}{{ $member->phone ? ' · '.$member->phone : '' }}</p>
    </div>
    <div class="list-actions">
        <span class="status {{ $member->status === 'active' ? '' : 'status-muted' }}">{{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
        <a class="btn" href="{{ route('members.edit', $member) }}">Edit</a>
        <form method="POST" action="{{ route('members.destroy', $member) }}" data-confirm="Hapus anggota ini?">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Hapus</button>
        </form>
    </div>
</div>

<section class="panel">
    <dl class="metadata">
        <div><dt>Bergabung</dt><dd>{{ $member->join_date->translatedFormat('d M Y') }}</dd></div>
        <div><dt>Status</dt><dd>{{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}</dd></div>
        <div><dt>Alamat</dt><dd>{{ $member->address ?: 'Tidak tercantum' }}</dd></div>
        <div><dt>Riwayat ditampilkan</dt><dd>{{ $member->borrows->count() }} peminjaman terakhir</dd></div>
    </dl>
</section>

<section class="section">
    <div class="section-head"><div><p class="kicker">Riwayat</p><h2>Peminjaman anggota</h2></div></div>
    @if($member->borrows->isEmpty())
        <div class="empty-state"><h3>Belum ada riwayat</h3><p>Anggota ini belum pernah tercatat meminjam buku.</p></div>
    @else
        <div class="list-stack">
            @foreach($member->borrows as $borrow)
                <article class="list-card">
                    <img class="list-cover" src="{{ $borrow->book->cover_url }}" alt="Cover buku {{ $borrow->book->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
                    <div>
                        <h3><a href="{{ route('borrows.show', $borrow) }}">{{ $borrow->book->title }}</a></h3>
                        <p>Pinjam {{ $borrow->borrow_date->translatedFormat('d M Y') }} · jatuh tempo {{ $borrow->due_date->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="status {{ $borrow->status === 'returned' ? '' : ($borrow->is_overdue ? 'status-danger' : 'status-warning') }}">
                        {{ $borrow->status === 'returned' ? 'Dikembalikan' : ($borrow->is_overdue ? 'Terlambat' : 'Dipinjam') }}
                    </span>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
