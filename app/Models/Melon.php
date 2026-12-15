<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Melon extends Model
{
    protected $fillable = [
        'nama',
        'jenis',
        'harga',
        'stok_kg',
        'greenhouse',
        'jadwal_panen',
        'status',
        'tingkat_manis',
        'estimasi_berat',
        'kualitas',
        'brix',
        'deskripsi',
        'short_description',
        'detail_badge_label',
        'gambar',
        'detail_image_url',
    ];

    protected $casts = [
        'jadwal_panen' => 'date',
        'harga' => 'integer',
        'stok_kg' => 'integer',
        'brix' => 'decimal:1',
    ];

    public function getImageUrlAttribute(): string
    {
        return asset($this->imagePath($this->attributes['gambar'] ?? ''));
    }

    public function getDetailImageUrlAttribute(): ?string
    {
        $path = $this->attributes['detail_image_url'] ?? null;

        return $path ? asset($this->imagePath($path)) : null;
    }

    public function getCartImageUrlAttribute(): string
    {
        $detail = $this->attributes['detail_image_url'] ?? null;

        if (!empty($detail)) {
            return asset($this->imagePath((string) $detail));
        }

        return $this->image_url;
    }

    public function getHargaPerKgAttribute(): int
    {
        return (int) ($this->attributes['harga'] ?? 0);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Komentar::class, 'melon_id');
    }

    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    private function imagePath(string $path): string
    {
        return str_starts_with($path, 'images/') ? $path : 'images/'.$path;
    }
}