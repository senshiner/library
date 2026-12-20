<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'isbn', 'description', 'cover', 'quantity', 'available',
        'published_year', 'publisher', 'category_id',
    ];

    protected $casts = [
        'published_year' => 'integer',
        'quantity' => 'integer',
        'available' => 'integer',
    ];

    public function getCoverUrlAttribute(): string
    {
        if (! $this->cover) {
            return asset('images/cover-placeholder.svg');
        }

        if ($this->isExternalCover()) {
            return $this->cover;
        }

        $cover = ltrim(str_replace('\\', '/', $this->cover), '/');

        if (str_contains($cover, '..')) {
            return asset('images/cover-placeholder.svg');
        }

        if (file_exists(public_path($cover))) {
            return asset($cover);
        }

        return Storage::disk('public')->url($cover);
    }

    public function isExternalCover(): bool
    {
        if (! is_string($this->cover)) {
            return false;
        }

        $parts = parse_url($this->cover);

        return ($parts['scheme'] ?? null) === 'https'
            && ($parts['host'] ?? null) === 'covers.openlibrary.org'
            && str_starts_with($parts['path'] ?? '', '/b/');
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->available > 0;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function borrows(): HasMany
    {
        return $this->hasMany(Borrow::class);
    }
}
