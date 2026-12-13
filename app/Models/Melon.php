<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Melon extends Model
{
    protected $fillable = [
        'nama',
        'jenis',
        'harga',
        'stok_kg',
        'greenhouse',
        'jadwal_panen',
        'brix',
        'deskripsi',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok_kg' => 'integer',
            'brix' => 'decimal:1',
        ];
    }
}
