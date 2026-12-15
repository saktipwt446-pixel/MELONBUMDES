<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    protected $fillable = [
        'melon_id',
        'tanggal_panen',
        'tipe',
        'jumlah_stok',
        'catatan',
        'greenhouse',
        'saldo_sebelum',
        'sisa_stok',
    ];

    protected $casts = [
        'tanggal_panen' => 'date',
        'jumlah_stok' => 'integer',
        'saldo_sebelum' => 'integer',
        'sisa_stok' => 'integer',
    ];

    public function melon(): BelongsTo
    {
        return $this->belongsTo(Melon::class);
    }
}
