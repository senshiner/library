<?php

namespace App\Services;

use App\Support\Isbn;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BukuIndonesiaClient
{
    /**
     * Ambil metadata satu buku berdasarkan ISBN.
     *
     * Mengembalikan null bila ISBN tidak valid, buku tidak ditemukan,
     * API tidak terjangkau, atau respons tidak lengkap. Pemanggil tetap
     * bisa mengisi form secara manual.
     */
    public function lookup(string $isbn): ?array
    {
        $isbn = Isbn::normalize($isbn);

        if (! Isbn::isValid($isbn)) {
            return null;
        }

        $cacheKey = 'buku-indonesia:isbn:'.$isbn;
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        $base = rtrim((string) config('services.buku_indonesia.base_url'), '/').'/';

        try {
            $response = Http::acceptJson()
                ->timeout(5)
                ->get($base.'isbn/'.$isbn.'.json');
        } catch (ConnectionException $exception) {
            Log::warning('Buku Indonesia API tidak terjangkau.', [
                'isbn' => $isbn,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }

        if (! $response->successful() || ! is_array($response->json())) {
            return null;
        }

        $book = $this->normalizeRecord($response->json(), $isbn);

        // Kegagalan tidak di-cache agar lookup bisa dicoba lagi saat API pulih.
        if ($book !== null) {
            Cache::put($cacheKey, $book, now()->addDay());
        }

        return $book;
    }

    private function normalizeRecord(array $record, string $requestedIsbn): ?array
    {
        $title = $this->cleanString($record['title'] ?? null, 255);
        $authors = collect($record['authors'] ?? [])
            ->map(fn ($author) => $this->cleanString($author, 255))
            ->filter()
            ->values();

        if ($title === null || $authors->isEmpty()) {
            return null;
        }

        $isbn = Isbn::normalize($record['isbn13'] ?? $record['isbn10'] ?? $requestedIsbn);
        if (! Isbn::isValid($isbn)) {
            $isbn = $requestedIsbn;
        }

        $year = filter_var($record['year'] ?? null, FILTER_VALIDATE_INT);
        $year = $year !== false && $year >= 1000 && $year <= now()->year ? $year : null;

        $categories = collect($record['categories'] ?? [])
            ->map(fn ($category) => $this->cleanString($category, 100))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return [
            'title' => $title,
            'author' => $authors->implode(', '),
            'isbn' => $isbn,
            'publisher' => $this->cleanString($record['publisher'] ?? null, 255),
            'published_year' => $year,
            'categories' => $categories,
            'cover_url' => $this->validCoverUrl($record['coverUrl'] ?? null),
            'source_url' => $this->validSourceUrl($record['openLibraryUrl'] ?? null),
        ];
    }

    private function cleanString(mixed $value, int $max): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');

        return $value === '' ? null : mb_substr($value, 0, $max);
    }

    private function validCoverUrl(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $parts = parse_url($value);

        return ($parts['scheme'] ?? null) === 'https'
            && ($parts['host'] ?? null) === 'covers.openlibrary.org'
            && str_starts_with($parts['path'] ?? '', '/b/')
            ? $value
            : null;
    }

    private function validSourceUrl(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $parts = parse_url($value);

        return ($parts['scheme'] ?? null) === 'https'
            && ($parts['host'] ?? null) === 'openlibrary.org'
            ? $value
            : null;
    }
}
