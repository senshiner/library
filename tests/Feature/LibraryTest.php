<?php

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

function libraryFixtures(): array
{
    $user = User::factory()->create();
    $category = Category::create(['name' => 'Novel']);
    $book = Book::create([
        'title' => 'Hujan',
        'author' => 'Tere Liye',
        'isbn' => '9786020324784',
        'quantity' => 2,
        'available' => 2,
        'published_year' => 2016,
        'publisher' => 'Gramedia Pustaka Utama',
        'category_id' => $category->id,
    ]);
    $member = Member::create([
        'name' => 'Ahmad Santoso',
        'email' => 'ahmad@example.com',
        'join_date' => today()->subYear(),
        'status' => 'active',
    ]);

    return [$user, $category, $book, $member];
}

test('profile routes are registered', function () {
    [$user] = libraryFixtures();

    $this->actingAs($user)->get(route('profile.edit'))->assertOk();
});

test('assets use https behind a trusted proxy', function () {
    [$user] = libraryFixtures();

    $this->actingAs($user)
        ->withHeaders([
            'X-Forwarded-Host' => 'library.example.com',
            'X-Forwarded-Proto' => 'https',
        ])
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('https://library.example.com/build/assets/', false)
        ->assertDontSee('http://library.example.com/build/assets/', false);
});

test('catalog search filters by isbn category and availability', function () {
    [$user, $category, $book] = libraryFixtures();
    Book::create([
        'title' => 'Buku Habis',
        'author' => 'Penulis Lain',
        'quantity' => 1,
        'available' => 0,
        'category_id' => $category->id,
    ]);

    $this->actingAs($user)
        ->get(route('books.index', [
            'search' => '978-602-032478-4',
            'category' => $category->id,
            'availability' => 'available',
        ]))
        ->assertOk()
        ->assertSee($book->title)
        ->assertDontSee('Buku Habis');
});

test('isbn lookup returns normalized metadata and handles missing api data', function () {
    [$user] = libraryFixtures();

    Http::fake([
        '*/isbn/9786020324784.json' => Http::response([
            'title' => 'Hujan',
            'authors' => ['Tere Liye'],
            'publisher' => 'Gramedia Pustaka Utama',
            'year' => 2016,
            'isbn13' => '9786020324784',
            'categories' => ['Novel'],
            'coverUrl' => 'https://covers.openlibrary.org/b/id/123-M.jpg',
            'openLibraryUrl' => 'https://openlibrary.org/books/OL123M',
        ]),
        '*/isbn/9789792248616.json' => Http::response([], 404),
    ]);

    $this->actingAs($user)
        ->getJson(route('books.lookup-isbn', ['isbn' => '978-602-032478-4']))
        ->assertOk()
        ->assertJsonPath('book.title', 'Hujan')
        ->assertJsonPath('book.cover_url', 'https://covers.openlibrary.org/b/id/123-M.jpg');

    $this->actingAs($user)
        ->getJson(route('books.lookup-isbn', ['isbn' => '9789792248616']))
        ->assertNotFound()
        ->assertJsonPath('message', 'Metadata ISBN tidak ditemukan atau API sedang tidak terjangkau. Form tetap bisa diisi manual.');
});

test('invalid and duplicate isbn values are rejected after normalization', function () {
    [$user, $category] = libraryFixtures();

    $payload = [
        'title' => 'Duplikat',
        'author' => 'Penulis',
        'category_id' => $category->id,
        'quantity' => 1,
    ];

    $this->actingAs($user)
        ->post(route('books.store'), [...$payload, 'isbn' => '978-602-032478-4'])
        ->assertSessionHasErrors('isbn');

    $this->actingAs($user)
        ->post(route('books.store'), [...$payload, 'isbn' => '9786020324785'])
        ->assertSessionHasErrors('isbn');
});

test('borrow reduces stock and overdue return restores it once', function () {
    [$user, $category, $book, $member] = libraryFixtures();

    $this->actingAs($user)->post(route('borrows.store'), [
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrow_date' => today()->subDays(20)->toDateString(),
        'due_date' => today()->subDay()->toDateString(),
    ])->assertRedirect();

    $borrow = Borrow::firstOrFail();
    expect($book->fresh()->available)->toBe(1)
        ->and($borrow->is_overdue)->toBeTrue();

    $this->actingAs($user)->post(route('borrows.return', $borrow))->assertRedirect();
    expect($book->fresh()->available)->toBe(2);

    $this->actingAs($user)->post(route('borrows.return', $borrow))->assertRedirect();
    expect($book->fresh()->available)->toBe(2);
});

test('book is not overdue on its due date', function () {
    [$user, $category, $book, $member] = libraryFixtures();

    $borrow = Borrow::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'user_id' => $user->id,
        'borrow_date' => today()->subDays(14),
        'due_date' => today(),
        'status' => 'borrowed',
    ]);

    expect($borrow->is_overdue)->toBeFalse();
});

test('books and members with loan history cannot be deleted', function () {
    [$user, $category, $book, $member] = libraryFixtures();

    Borrow::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'user_id' => $user->id,
        'borrow_date' => today()->subDays(20),
        'due_date' => today()->subDays(6),
        'return_date' => today()->subDays(5),
        'status' => 'returned',
    ]);

    $this->actingAs($user)->delete(route('books.destroy', $book))->assertSessionHas('error');
    $this->actingAs($user)->delete(route('members.destroy', $member))->assertSessionHas('error');

    $this->assertDatabaseHas('books', ['id' => $book->id]);
    $this->assertDatabaseHas('members', ['id' => $member->id]);
});

test('member email is normalized and future join dates are rejected', function () {
    [$user] = libraryFixtures();

    $this->actingAs($user)->post(route('members.store'), [
        'name' => 'Siti Rahayu',
        'email' => 'SITI@EXAMPLE.COM',
        'join_date' => today()->toDateString(),
        'status' => 'active',
    ])->assertRedirect(route('members.index'));

    $this->assertDatabaseHas('members', ['email' => 'siti@example.com']);

    $this->actingAs($user)->post(route('members.store'), [
        'name' => 'Dari Masa Depan',
        'email' => 'future@example.com',
        'join_date' => today()->addDay()->toDateString(),
        'status' => 'active',
    ])->assertSessionHasErrors('join_date');
});
