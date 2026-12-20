<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use RuntimeException;

class BooksTableSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->localBooks() as $data) {
            $categoryName = $data['category'];
            unset($data['category']);
            $this->upsertBook($data, $categoryName);
        }

        $snapshotPath = database_path('seeders/data/buku-indonesia-demo.json');
        $snapshot = json_decode(file_get_contents($snapshotPath), true, flags: JSON_THROW_ON_ERROR);

        if (! is_array($snapshot['books'] ?? null)) {
            throw new RuntimeException('Snapshot Buku Indonesia tidak memiliki daftar buku.');
        }

        foreach ($snapshot['books'] as $record) {
            $categories = array_values(array_filter($record['categories'] ?? []));
            $categoryName = $categories[0] ?? 'Nonfiksi Umum';
            $quantity = 2 + (array_sum(str_split((string) $record['isbn13'])) % 4);

            $this->upsertBook([
                'title' => $record['title'],
                'author' => implode(', ', $record['authors']),
                'isbn' => $record['isbn13'],
                'description' => null,
                'cover' => $record['coverUrl'] ?? null,
                'quantity' => $quantity,
                'available' => $quantity,
                'published_year' => $record['year'] ?? null,
                'publisher' => $record['publisher'] ?? null,
            ], $categoryName);
        }
    }

    private function upsertBook(array $data, string $categoryName): void
    {
        $category = Category::firstOrCreate(['name' => $categoryName]);
        $book = $data['isbn'] !== null
            ? Book::firstOrNew(['isbn' => $data['isbn']])
            : Book::firstOrNew([
                'title' => $data['title'],
                'author' => $data['author'],
            ]);

        $book->isbn = $data['isbn'];

        $book->fill([
            'title' => $data['title'],
            'author' => $data['author'],
            'description' => $data['description'],
            'cover' => $data['cover'],
            'published_year' => $data['published_year'],
            'publisher' => $data['publisher'],
            'category_id' => $category->id,
        ]);

        if (! $book->exists) {
            $book->quantity = $data['quantity'];
            $book->available = $data['available'];
        }

        $book->save();
    }

    private function localBooks(): array
    {
        return [
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'isbn' => '9789793062792', 'description' => 'Kisah persahabatan anak-anak di Belitung', 'cover' => 'covers/real-01.jpg', 'quantity' => 5, 'available' => 5, 'published_year' => 2005, 'publisher' => 'Bentang Pustaka', 'category' => 'Fiksi'],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'isbn' => '9789799731234', 'description' => 'Novel sejarah tentang masa kolonial', 'cover' => 'covers/real-02.jpg', 'quantity' => 3, 'available' => 3, 'published_year' => 2005, 'publisher' => 'Lentera Dipantara', 'category' => 'Fiksi'],
            ['title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'isbn' => '9786024125189', 'description' => 'Filsafat Stoa untuk kehidupan modern', 'cover' => 'covers/real-03.jpg', 'quantity' => 4, 'available' => 4, 'published_year' => 2018, 'publisher' => 'Penerbit Buku Kompas', 'category' => 'Non-Fiksi'],
            ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'isbn' => '9786024244163', 'description' => 'Riwayat singkat umat manusia', 'cover' => 'covers/real-04.jpg', 'quantity' => 2, 'available' => 2, 'published_year' => 2017, 'publisher' => 'Kepustakaan Populer Gramedia (KPG)', 'category' => 'Sejarah'],
            ['title' => 'Ronggeng Dukuh Paruk', 'author' => 'Ahmad Tohari', 'isbn' => null, 'description' => 'Kisah Srintil, penari ronggeng di Dukuh Paruk', 'cover' => 'covers/real-05.jpg', 'quantity' => 4, 'available' => 4, 'published_year' => 1982, 'publisher' => 'Gramedia Pustaka Utama', 'category' => 'Fiksi'],
            ['title' => 'Cantik Itu Luka', 'author' => 'Eka Kurniawan', 'isbn' => null, 'description' => 'Saga keluarga di kota fiktif Halimunda', 'cover' => 'covers/real-06.jpg', 'quantity' => 3, 'available' => 3, 'published_year' => 2002, 'publisher' => 'Gramedia Pustaka Utama', 'category' => 'Fiksi'],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'isbn' => '9786020667188', 'description' => 'Cara mudah membangun kebiasaan baik', 'cover' => 'covers/real-07.jpg', 'quantity' => 6, 'available' => 6, 'published_year' => 2019, 'publisher' => 'Gramedia Pustaka Utama', 'category' => 'Non-Fiksi'],
            ['title' => 'Laut Bercerita', 'author' => 'Leila S. Chudori', 'isbn' => '9786024246945', 'description' => 'Novel tentang aktivis yang hilang di era Orde Baru', 'cover' => 'covers/real-08.jpg', 'quantity' => 4, 'available' => 4, 'published_year' => 2017, 'publisher' => 'Kepustakaan Populer Gramedia', 'category' => 'Fiksi'],
            ['title' => 'Bumi', 'author' => 'Tere Liye', 'isbn' => '9786020301129', 'description' => 'Petualangan Raib dan kawan-kawan di dunia paralel', 'cover' => 'covers/real-09.jpg', 'quantity' => 5, 'available' => 5, 'published_year' => 2014, 'publisher' => 'Gramedia Pustaka Utama', 'category' => 'Fiksi'],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => null, 'description' => 'Panduan menulis kode yang bersih dan mudah dirawat', 'cover' => 'covers/real-10.jpg', 'quantity' => 2, 'available' => 2, 'published_year' => 2008, 'publisher' => 'Pearson', 'category' => 'Sains & Teknologi'],
        ];
    }
}
