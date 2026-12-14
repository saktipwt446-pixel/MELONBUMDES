<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MelonComment extends Model
{
    protected $fillable = [
        'author_name',
        'body',
        'commented_at',
    ];

    protected $casts = [
        'commented_at' => 'datetime',
    ];

    public function melon(): BelongsTo
    {
        return $this->belongsTo(Melon::class);
    }
}
