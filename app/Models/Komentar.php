<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Komentar extends Model
{
    protected $table = 'melon_comments';

    protected $fillable = [
        'melon_id',
        'author_name',
        'body',
        'commented_at',
        'status',
        'reply',
    ];

    protected $casts = [
        'commented_at' => 'datetime',
    ];

    public function melon(): BelongsTo
    {
        return $this->belongsTo(Melon::class);
    }
}
