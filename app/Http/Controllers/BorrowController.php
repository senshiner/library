<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BorrowController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        if (! in_array($status, ['all', 'active', 'overdue', 'returned'], true)) {
            $status = 'all';
        }

        $borrows = Borrow::with(['book.category', 'member'])
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '\\%_').'%';
                $query->where(function ($query) use ($term) {
                    $query->whereHas('book', fn ($query) => $query
                        ->where('title', 'like', $term)
                        ->orWhere('author', 'like', $term)
                        ->orWhere('isbn', 'like', $term))
                        ->orWhereHas('member', fn ($query) => $query
                            ->where('name', 'like', $term)
                            ->orWhere('email', 'like', $term));
                });
            })
            ->when($status === 'active', fn ($query) => $query
                ->whereIn('status', ['borrowed', 'overdue'])
                ->whereDate('due_date', '>=', today()))
            ->when($status === 'overdue', fn ($query) => $query
                ->whereIn('status', ['borrowed', 'overdue'])
                ->whereDate('due_date', '<', today()))
            ->when($status === 'returned', fn ($query) => $query->where('status', 'returned'))
            ->orderByRaw("CASE WHEN status = 'returned' THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->orderByDesc('borrow_date')
            ->paginate(20)
            ->withQueryString();

        return view('borrows.index', compact('borrows', 'search', 'status'));
    }

    public function create(Request $request)
    {
        $selectedBookId = old('book_id', $request->query('book_id'));
        $selectedBookId = is_numeric($selectedBookId) ? (int) $selectedBookId : null;

        $books = Book::with('category')
            ->where(function ($query) use ($selectedBookId) {
                $query->where('available', '>', 0);

                if ($selectedBookId !== null) {
                    $query->orWhere('id', $selectedBookId);
                }
            })
            ->orderBy('title')
            ->get();

        $members = Member::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('borrows.create', compact('books', 'members', 'selectedBookId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'member_id' => [
                'required',
                'integer',
                Rule::exists('members', 'id')->where('status', 'active'),
            ],
            'borrow_date' => ['required', 'date', 'before_or_equal:today'],
            'due_date' => ['required', 'date', 'after:borrow_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $borrow = DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->available < 1) {
                return null;
            }

            $borrow = Borrow::create([
                'book_id' => $book->id,
                'member_id' => $validated['member_id'],
                'user_id' => Auth::id(),
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'borrowed',
                'notes' => $validated['notes'] ?? null,
            ]);

            $book->decrement('available');

            return $borrow;
        });

        if ($borrow === null) {
            return back()->withInput()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        return redirect()->route('borrows.show', $borrow)
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Borrow $borrow)
    {
        $borrow->load(['book.category', 'member', 'user']);

        return view('borrows.show', compact('borrow'));
    }

    public function returnBook(Borrow $borrow)
    {
        $returned = DB::transaction(function () use ($borrow) {
            $lockedBorrow = Borrow::whereKey($borrow->id)->lockForUpdate()->firstOrFail();

            if ($lockedBorrow->status === 'returned') {
                return false;
            }

            $book = Book::whereKey($lockedBorrow->book_id)->lockForUpdate()->firstOrFail();

            $lockedBorrow->update([
                'return_date' => today(),
                'status' => 'returned',
            ]);

            $book->available = min($book->quantity, $book->available + 1);
            $book->save();

            return true;
        });

        if (! $returned) {
            return back()->with('error', 'Buku sudah ditandai sebagai dikembalikan.');
        }

        return redirect()->route('borrows.show', $borrow)
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}
