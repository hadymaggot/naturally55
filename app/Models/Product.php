<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'produk',
        'deskripsi',
        'status',
        'tokopedia_url',
        'harga',
        'kategori_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id',
            'id_kategori');
    }

    public function hasImage(): bool
    {
        return $this->image && Storage::disk('public')->exists($this->image);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->hasImage()) {
            return asset('storage/'.$this->image);
        }

        return asset('assets/img/product-placeholder.svg');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeFilter($query, ?string $kategori, ?string $status)
    {
        return $query
            ->when($kategori, fn ($q, $value) => $q->where('kategori_id', $value))
            ->when($status, fn ($q, $value) => $q->where('status', $value));
    }

    public function scopeSortBy($query, ?string $key)
    {
        return match ($key) {
            'termurah' => $query->orderBy('harga'),
            'termahal' => $query->orderByDesc('harga'),
            'nama' => $query->orderBy('produk'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            default => $query->latest(),
        };
    }

    public function scopeAvailable($query, bool $only)
    {
        return $only ? $query->where('status', '!=', 'habis') : $query;
    }

    public function scopePriceRange($query, ?float $min, ?float $max)
    {
        return $query
            ->when($min !== null, fn ($q) => $q->where('harga', '>=', $min / 1000))
            ->when($max !== null, fn ($q) => $q->where('harga', '<=', $max / 1000));
    }

    public function scopeSearch($query, ?string $keyword)
    {
        if (! $keyword) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('produk', 'like', "%{$keyword}%")
                ->orWhere('deskripsi', 'like', "%{$keyword}%")
                ->orWhereHas('category', fn ($c) => $c->where('kategori', 'like', "%{$keyword}%"));
        });
    }
}
