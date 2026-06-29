<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Statistic extends Model
{
    use HasTranslations;

    public array $translatable = ['label'];

    protected $fillable = ['value', 'suffix', 'icon', 'label', 'sort_order'];
}
