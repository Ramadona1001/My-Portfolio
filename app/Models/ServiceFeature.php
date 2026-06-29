<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ServiceFeature extends Model
{
    use HasTranslations;

    public array $translatable = ['text'];

    protected $fillable = ['service_id', 'text', 'sort_order'];
}
