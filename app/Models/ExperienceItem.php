<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ExperienceItem extends Model
{
    use HasTranslations;

    public array $translatable = ['title', 'description'];

    protected $fillable = [
        'type', 'date_display', 'date_start', 'date_end', 'title', 'organization', 'description', 'sort_order',
    ];
}
