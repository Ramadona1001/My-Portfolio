<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeroTypingPhrase extends Model
{
    use HasTranslations;

    public array $translatable = ['phrase'];

    protected $fillable = ['phrase', 'sort_order'];
}
