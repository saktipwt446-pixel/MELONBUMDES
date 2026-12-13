<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Melon extends Model
{
    protected $fillable = [
        'nama',
        'jenis',
        'harga_per_kg',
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
        'gambar',
    ];

    protected $casts = [
        'jadwal_panen' => 'date',
        'harga_per_kg' => 'integer',
        'harga' => 'integer',
        'stok_kg' => 'integer',
        'brix' => 'decimal:1',
    ];
}
