<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Destination extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'address',
        'latitude', 'longitude', 'ticket_price', 'open_time', 'close_time', 'image',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'ticket_price' => 'integer',
    ];

    // URL memakai slug, misalnya /destinasi/pantai-losari
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /* ---------- Accessor (data siap tampil) ---------- */

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return $this->bundledPhoto()
                ? asset('images/destinasi/'.$this->slug.'.jpg')
                : asset('images/destinasi-contoh.jpg');
        }

        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : asset('storage/'.$this->image);
    }

    /** @return array{author: string, source: string, license: string}|null */
    public function bundledPhoto(): ?array
    {
        if ($this->image) {
            return null;
        }

        return config('destination-photos')[$this->slug] ?? null;
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->ticket_price > 0
            ? 'Rp '.number_format($this->ticket_price, 0, ',', '.')
            : 'Gratis';
    }

    public function getHoursLabelAttribute(): string
    {
        return str_replace(':', '.', substr($this->open_time, 0, 5))
            .' - '
            .str_replace(':', '.', substr($this->close_time, 0, 5));
    }

    // Rata-rata rating; memakai hasil withAvg() bila tersedia agar tidak ada query tambahan
    public function getRatingAvgAttribute(): ?float
    {
        $avg = array_key_exists('reviews_avg_rating', $this->attributes)
            ? $this->attributes['reviews_avg_rating']
            : $this->reviews()->avg('rating');

        return $avg ? round((float) $avg, 1) : null;
    }

    public function getRatingTextAttribute(): string
    {
        return $this->rating_avg
            ? number_format($this->rating_avg, 1, ',', '.').'/5'
            : 'Belum ada ulasan';
    }

    /* ---------- Scope (pencarian, filter, urutan) ---------- */

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('address', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    public function scopeInCategories(Builder $query, array $slugs): Builder
    {
        $slugs = array_values(array_filter($slugs, 'is_string'));

        if (empty($slugs)) {
            return $query;
        }

        return $query->whereHas('category', function (Builder $q) use ($slugs) {
            $q->whereIn('slug', $slugs);
        });
    }

    // Membutuhkan withAvg('reviews','rating') dan withCount('reviews') pada query
    public function scopeUrutkan(Builder $query, ?string $urut): Builder
    {
        switch ($urut) {
            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;
            case 'termurah':
                $query->orderBy('ticket_price');
                break;
            case 'terbaru':
                $query->orderByDesc('created_at');
                break;
            default:
                $query->orderByDesc('reviews_count');
        }

        return $query->orderBy('name');
    }
}
