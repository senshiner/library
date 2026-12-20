<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoBorrowsSeeder extends Seeder
{
    public function run(): void
    {
        if (Borrow::exists()) {
            return;
        }

        $user = User::where('email', 'demo@example.com')->first();
        $members = Member::where('status', 'active')->orderBy('id')->get();
        $books = Book::whereIn('title', [
            'Negeri 5 Menara',
            'Hujan',
            'Sang Pemimpi',
            'Filosofi Teras',
            'Bumi Manusia',
        ])->get()->keyBy('title');

        if (! $user || $members->count() < 2 || $books->count() < 5) {
            return;
        }

        $loans = [
            ['Negeri 5 Menara', 0, today()->subDays(4), today()->addDays(10), null, 'borrowed'],
            ['Hujan', 1, today()->subDays(9), today()->addDays(5), null, 'borrowed'],
            ['Sang Pemimpi', 0, today()->subDays(21), today()->subDays(7), null, 'borrowed'],
            ['Filosofi Teras', 1, today()->subDays(30), today()->subDays(16), today()->subDays(15), 'returned'],
            ['Bumi Manusia', 0, today()->subDays(2), today()->addDays(12), null, 'borrowed'],
        ];

        DB::transaction(function () use ($loans, $books, $members, $user) {
            foreach ($loans as [$title, $memberIndex, $borrowDate, $dueDate, $returnDate, $status]) {
                $book = $books[$title];

                Borrow::create([
                    'book_id' => $book->id,
                    'member_id' => $members[$memberIndex]->id,
                    'user_id' => $user->id,
                    'borrow_date' => $borrowDate,
                    'due_date' => $dueDate,
                    'return_date' => $returnDate,
                    'status' => $status,
                    'notes' => 'Data peminjaman demo.',
                ]);

                if ($status !== 'returned') {
                    $book->decrement('available');
                }
            }
        });
    }
}
