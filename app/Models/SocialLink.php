<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = [
        'platform', 'url', 'icon_class',
        'show_in_hero', 'show_in_contact', 'show_in_footer', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'show_in_hero' => 'boolean',
            'show_in_contact' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }
}
