<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostRedirect extends Model
{
    protected $fillable = [
        'locale',
        'from_slug',
        'to_slug',
        'status_code',
    ];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
        ];
    }
}