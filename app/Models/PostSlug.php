<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostSlug extends Model
{
    protected $fillable = [
        'post_id',
        'locale',
        'slug',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}