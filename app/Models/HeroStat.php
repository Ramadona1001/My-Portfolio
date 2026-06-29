<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeroStat extends Model
{
    use HasTranslations;

    public array $translatable = ['label'];

    protected $fillable = ['icon', 'value', 'label', 'sort_order'];
}
