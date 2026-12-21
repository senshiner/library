<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function () {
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
