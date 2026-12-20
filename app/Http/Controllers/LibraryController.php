<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\Member;

class LibraryController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'totalBooks' => Book::count(),
            'availableCopies' => (int) Book::sum('available'),
            'totalMembers' => Member::where('status', 'active')->count(),
            'activeBorrows' => Borrow::whereIn('status', ['borrowed', 'overdue'])->count(),
            'overdueBorrows' => Borrow::whereIn('status', ['borrowed', 'overdue'])
                ->whereDate('due_date', '<', today())
                ->count(),
        ];

        $featuredBooks = Book::with('category')
            ->withCount('borrows')
            ->orderByDesc('borrows_count')
            ->orderByDesc('available')
            ->orderBy('title')
            ->limit(8)
            ->get();

        $newestBooks = Book::with('category')
            ->orderByDesc('published_year')
            ->orderBy('title')
            ->limit(8)
            ->get();

        $shelves = Category::withCount('books')
            ->whereHas('books')
            ->orderByDesc('books_count')
            ->orderBy('name')
            ->limit(6)
            ->get()
            ->map(function (Category $category) {
                $category->setRelation(
                    'books',
                    $category->books()->orderBy('title')->limit(6)->get()
                );

                return $category;
            });

        $recentBorrows = Borrow::with(['book', 'member'])
            ->whereIn('status', ['borrowed', 'overdue'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'featuredBooks',
            'newestBooks',
            'shelves',
            'recentBorrows'
        ));
    }
}
