<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PricingFeature extends Model
{
    use HasTranslations;

    public array $translatable = ['text'];

    protected $fillable = ['pricing_plan_id', 'text', 'is_included', 'sort_order'];

    protected function casts(): array
    {
        return ['is_included' => 'boolean'];
    }
}
