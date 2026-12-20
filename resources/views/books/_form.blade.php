@php
    $isEdit = $book->exists;
    $externalCover = old('external_cover_url', $book->isExternalCover() ? $book->cover : '');
@endphp

<div class="lookup-box">
    <h3>Isi otomatis dari ISBN</h3>
    <p class="hint">Metadata diambil dari Buku Indonesia API. Hasilnya tetap bisa diubah sebelum disimpan.</p>
    <div class="lookup-row">
        <div class="field" style="flex:1">
            <label for="isbn">ISBN</label>
            <input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" inputmode="numeric" autocomplete="off" placeholder="9786020324784">
            @error('isbn')<span class="error">{{ $message }}</span>@enderror
        </div>
        <button class="btn btn-dark" type="button" data-isbn-lookup="{{ route('books.lookup-isbn') }}" style="align-self:end">Ambil metadata</button>
    </div>
    <p class="lookup-status" data-isbn-status aria-live="polite"></p>
</div>

<div class="form-grid">
    <div class="field field-full">
        <label for="title">Judul</label>
        <input id="title" name="title" value="{{ old('title', $book->title) }}" required maxlength="255">
        @error('title')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="author">Penulis</label>
        <input id="author" name="author" value="{{ old('author', $book->author) }}" required maxlength="255">
        @error('author')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $book->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="publisher">Penerbit</label>
        <input id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}" maxlength="255">
        @error('publisher')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="published_year">Tahun terbit</label>
        <input id="published_year" name="published_year" type="number" min="1000" max="{{ now()->year }}" value="{{ old('published_year', $book->published_year) }}">
        @error('published_year')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="quantity">Jumlah eksemplar</label>
        <input id="quantity" name="quantity" type="number" min="1" max="10000" value="{{ old('quantity', $book->quantity) }}" required>
        @error('quantity')<span class="error">{{ $message }}</span>@enderror
    </div>
    @if($isEdit)
        <div class="field">
            <label for="available">Eksemplar tersedia</label>
            <input id="available" name="available" type="number" min="0" max="10000" value="{{ old('available', $book->available) }}" required>
            <span class="hint">Tidak boleh melebihi jumlah dikurangi pinjaman aktif.</span>
            @error('available')<span class="error">{{ $message }}</span>@enderror
        </div>
    @endif
    <div class="field field-full">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" maxlength="2000" placeholder="Kosongkan bila sinopsis belum diketahui">{{ old('description', $book->description) }}</textarea>
        @error('description')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="cover">Upload cover sendiri</label>
        @if($isEdit && $book->cover)
            <img class="current-cover" src="{{ $book->cover_url }}" alt="Cover saat ini untuk {{ $book->title }}" onerror="this.onerror=null;this.src='{{ asset('images/cover-placeholder.svg') }}'">
        @endif
        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp">
        <span class="hint">JPG, PNG, atau WebP, maks 2 MB. Upload menggantikan cover eksternal.</span>
        @error('cover')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="external_cover_url">URL cover dari API</label>
        <input id="external_cover_url" name="external_cover_url" type="url" value="{{ $externalCover }}" placeholder="https://covers.openlibrary.org/...">
        <span class="hint">Hanya cover Open Library yang diterima.</span>
        @error('external_cover_url')<span class="error">{{ $message }}</span>@enderror
    </div>
</div>
