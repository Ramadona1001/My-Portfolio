<?php

namespace App\Models;

use App\Services\BlogSlugService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public array $translatable = ['name', 'description', 'featured_image_alt'];

    protected $fillable = [
        'parent_id',
        'slug',
        'name',
        'description',
        'image',
        'featured_image_alt',
        'type',
        'sort_order',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function slugs(): HasMany
    {
        return $this->hasMany(CategorySlug::class);
    }

    public function slugForLocale(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return app(BlogSlugService::class)->categorySlugForLocale($this, $locale);
    }

    public function scopeBlog(Builder $query): Builder
    {
        return $query->where('type', 'blog');
    }

    public function publishedPostsCount(): int
    {
        return $this->posts()->publicForLocale(app()->getLocale())->count();
    }
}