<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome', [
        'featuredBooks' => Book::with('category')
            ->orderByDesc('available')
            ->orderBy('title')
            ->limit(6)
            ->get(),
        'totalBooks' => Book::count(),
    ]);
})->middleware('demo.auto-login')->name('home');

Route::middleware(['demo.auto-login', 'auth'])->group(function () {
    Route::get('/dashboard', [LibraryController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/books/lookup-isbn', [BookController::class, 'lookupIsbn'])
        ->middleware('throttle:30,1')
        ->name('books.lookup-isbn');

    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
    Route::resource('borrows', BorrowController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::post('/borrows/{borrow}/return', [BorrowController::class, 'returnBook'])
        ->name('borrows.return');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
