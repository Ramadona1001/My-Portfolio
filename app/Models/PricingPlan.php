<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class PricingPlan extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public array $translatable = ['title', 'description', 'period_label'];

    protected $fillable = [
        'slug', 'title', 'description', 'price', 'currency', 'period_label', 'is_popular', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_popular' => 'boolean',
            'is_published' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function features()
    {
        return $this->hasMany(PricingFeature::class)->orderBy('sort_order');
    }
}
