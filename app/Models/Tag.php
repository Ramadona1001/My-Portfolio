<?php

namespace App\Models;

use App\Services\BlogSlugService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Tag extends Model
{
    use HasTranslations;

    public array $translatable = ['label', 'description'];

    protected $fillable = [
        'name',
        'slug',
        'label',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    public function slugs(): HasMany
    {
        return $this->hasMany(TagSlug::class);
    }

    public function displayName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $this->getTranslation('label', $locale, false)
            ?: $this->name
            ?: '';
    }

    public function slugForLocale(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return app(BlogSlugService::class)->tagSlugForLocale($this, $locale);
    }

    public function publishedPostsCount(): int
    {
        return $this->posts()->publicForLocale(app()->getLocale())->count();
    }
}