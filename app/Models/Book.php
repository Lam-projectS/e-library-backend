<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'judul_buku',
        'isbn',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok_buku',
        'rak_lokasi',
    ];

    public function borrowingItems(): HasMany
    {
        return $this->hasMany(BorrowingItem::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function scopeSearch(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['judul'] ?? null, fn ($q, $v) => $q->where('judul_buku', 'like', "%{$v}%"))
            ->when($filters['penulis'] ?? null, fn ($q, $v) => $q->where('penulis', 'like', "%{$v}%"))
            ->when($filters['isbn'] ?? null, fn ($q, $v) => $q->where('isbn', 'like', "%{$v}%"))
            ->when($filters['penerbit'] ?? null, fn ($q, $v) => $q->where('penerbit', 'like', "%{$v}%"))
            ->when($filters['tahun_terbit'] ?? null, fn ($q, $v) => $q->where('tahun_terbit', $v))
            ->when($filters['rak_lokasi'] ?? null, fn ($q, $v) => $q->where('rak_lokasi', 'like', "%{$v}%"))
            ->when($filters['category_id'] ?? null, fn ($q, $v) => $q->whereHas('categories', fn ($qq) => $qq->where('categories.id', $v)))
            ->when($filters['tersedia'] ?? null, fn ($q, $v) => $q->where('stok_buku', '>', 0));
    }

    public function averageRating(): ?float
    {
        return $this->reviews()->avg('rating');
    }

    public function reviewsCount(): int
    {
        return $this->reviews()->count();
    }
}
