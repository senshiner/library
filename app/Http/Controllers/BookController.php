<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Services\BukuIndonesiaClient;
use App\Support\Isbn;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $availability = $request->query('availability', 'all');
        $sort = $request->query('sort', 'title');

        if (! in_array($availability, ['all', 'available', 'unavailable'], true)) {
            $availability = 'all';
        }

        if (! in_array($sort, ['title', 'author', 'newest', 'oldest', 'available'], true)) {
            $sort = 'title';
        }

        $books = Book::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '\\%_').'%';
                $isbn = Isbn::normalize($search);

                $query->where(function ($query) use ($term, $isbn) {
                    $query->where('title', 'like', $term)
                        ->orWhere('author', 'like', $term)
                        ->orWhere('publisher', 'like', $term);

                    if ($isbn !== null) {
                        $query->orWhere('isbn', 'like', '%'.$isbn.'%');
                    }
                });
            })
            ->when(
                is_numeric($categoryId),
                fn ($query) => $query->where('category_id', (int) $categoryId)
            )
            ->when($availability === 'available', fn ($query) => $query->where('available', '>', 0))
            ->when($availability === 'unavailable', fn ($query) => $query->where('available', '<=', 0))
            ->when($sort === 'title', fn ($query) => $query->orderBy('title'))
            ->when($sort === 'author', fn ($query) => $query->orderBy('author')->orderBy('title'))
            ->when($sort === 'newest', fn ($query) => $query->orderByDesc('published_year')->orderBy('title'))
            ->when($sort === 'oldest', fn ($query) => $query->orderBy('published_year')->orderBy('title'))
            ->when($sort === 'available', fn ($query) => $query->orderByDesc('available')->orderBy('title'))
            ->paginate(24)
            ->withQueryString();

        $categories = Category::withCount('books')
            ->whereHas('books')
            ->orderBy('name')
            ->get();

        return view('books.index', compact(
            'books',
            'categories',
            'search',
            'categoryId',
            'availability',
            'sort'
        ));
    }

    public function create()
    {
        return view('books.create', [
            'book' => new Book(['quantity' => 1, 'available' => 1]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedBookData($request);
        $validated['available'] = $validated['quantity'];
        $validated['cover'] = $this->coverValue($request, $validated);

        unset($validated['external_cover_url']);

        try {
            Book::create($validated);
        } catch (Throwable $exception) {
            $this->deleteUploadedCover($validated['cover']);
            throw $exception;
        }

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan ke katalog.');
    }

    public function show(Book $book)
    {
        $book->load('category');
        $relatedBooks = Book::with('category')
            ->where('category_id', $book->category_id)
            ->whereKeyNot($book->id)
            ->orderByDesc('available')
            ->orderBy('title')
            ->limit(6)
            ->get();

        return view('books.show', compact('book', 'relatedBooks'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $this->validatedBookData($request, $book);
        $newCover = $this->coverValue($request, $validated, $book);
        unset($validated['external_cover_url']);

        try {
            [$error, $oldCover] = DB::transaction(function () use ($book, $validated, $newCover) {
                $lockedBook = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();
                $activeBorrows = $lockedBook->borrows()
                    ->whereIn('status', ['borrowed', 'overdue'])
                    ->count();

                if ($validated['quantity'] < $activeBorrows) {
                    return ['Jumlah buku tidak boleh lebih kecil dari total peminjaman aktif.', null];
                }

                if ($validated['available'] > $validated['quantity'] - $activeBorrows) {
                    return ['Stok tersedia tidak boleh melebihi jumlah buku dikurangi peminjaman aktif.', null];
                }

                $oldCover = $lockedBook->cover;
                $validated['cover'] = $newCover;
                $lockedBook->update($validated);

                return [null, $oldCover !== $newCover ? $oldCover : null];
            });
        } catch (Throwable $exception) {
            if ($newCover !== $book->cover) {
                $this->deleteUploadedCover($newCover);
            }

            throw $exception;
        }

        if ($error !== null) {
            if ($newCover !== $book->cover) {
                $this->deleteUploadedCover($newCover);
            }

            return back()->withInput()->withErrors(['quantity' => $error]);
        }

        $this->deleteUploadedCover($oldCover);

        return redirect()->route('books.show', $book)
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrows()->exists()) {
            return back()->with(
                'error',
                'Buku yang sudah memiliki riwayat peminjaman tidak dapat dihapus agar riwayat tetap utuh.'
            );
        }

        $cover = $book->cover;
        $book->delete();
        $this->deleteUploadedCover($cover);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    public function lookupIsbn(Request $request, BukuIndonesiaClient $client): JsonResponse
    {
        $validated = $request->validate([
            'isbn' => ['required', 'string', 'max:32'],
        ]);

        if (! Isbn::isValid($validated['isbn'])) {
            return response()->json([
                'message' => 'ISBN tidak valid. Periksa kembali angka dan digit pemeriksanya.',
            ], 422);
        }

        $book = $client->lookup($validated['isbn']);

        if ($book === null) {
            return response()->json([
                'message' => 'Metadata ISBN tidak ditemukan atau API sedang tidak terjangkau. Form tetap bisa diisi manual.',
            ], 404);
        }

        return response()->json(['book' => $book]);
    }

    private function validatedBookData(Request $request, ?Book $book = null): array
    {
        $request->merge([
            'title' => trim((string) $request->input('title', '')),
            'author' => trim((string) $request->input('author', '')),
            'isbn' => Isbn::normalize($request->input('isbn')),
            'publisher' => trim((string) $request->input('publisher', '')) ?: null,
            'description' => trim((string) $request->input('description', '')) ?: null,
            'external_cover_url' => trim((string) $request->input('external_cover_url', '')) ?: null,
        ]);

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'isbn' => [
                'nullable',
                'string',
                'max:13',
                function (string $attribute, mixed $value, Closure $fail) {
                    if ($value !== null && ! Isbn::isValid($value)) {
                        $fail('ISBN harus berupa ISBN-10 atau ISBN-13 yang valid.');
                    }
                },
                Rule::unique('books', 'isbn')->ignore($book),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:'.now()->year],
            'publisher' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'external_cover_url' => [
                'nullable',
                'url:https',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail) {
                    if ($value === null) {
                        return;
                    }

                    $parts = parse_url($value);
                    if (($parts['host'] ?? null) !== 'covers.openlibrary.org'
                        || ! str_starts_with($parts['path'] ?? '', '/b/')) {
                        $fail('URL cover eksternal hanya menerima cover Open Library dari hasil API.');
                    }
                },
            ],
        ];

        if ($book) {
            $rules['available'] = ['required', 'integer', 'min:0', 'max:10000'];
        }

        return $request->validate($rules);
    }

    private function coverValue(Request $request, array $validated, ?Book $book = null): ?string
    {
        if ($request->hasFile('cover')) {
            return $request->file('cover')->store('covers/uploads', 'public');
        }

        return $validated['external_cover_url'] ?? $book?->cover;
    }

    private function deleteUploadedCover(?string $cover): void
    {
        if ($cover !== null && str_starts_with($cover, 'covers/uploads/')) {
            Storage::disk('public')->delete($cover);
        }
    }
}
