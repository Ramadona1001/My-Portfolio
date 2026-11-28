<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class PortfolioProject extends Model
{
    use HasTranslations;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'client_name',
        'summary',
        'challenge',
        'solution',
        'outcome',
        'meta_title',
        'meta_description',
        'keywords',
        'canonical_url',
        'robots',
        'og_image',
        'schema_type',
        'cover_image',
        'project_url',
        'completed_on',
        'is_featured',
        'is_published',
        'display_order',
    ];

    public array $translatable = [
        'title',
        'summary',
        'challenge',
        'solution',
        'outcome',
        'meta_title',
        'meta_description',
        'keywords',
    ];

    protected function casts(): array
    {
        return [
            'completed_on' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class)->orderBy('display_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('id');
    }

    public function duplicate(): self
    {
        $copy = $this->replicate(['slug']);
        $copy->slug = static::availableSlug($this->slug);
        $copy->is_published = false;
        $copy->is_featured = false;
        $copy->display_order = ((int) static::query()->max('display_order')) + 1;

        $titles = $this->getTranslations('title');

        foreach ($titles as $locale => $title) {
            if (is_string($title) && $title !== '') {
                $titles[$locale] = $title.' copy';
            }
        }

        $copy->setTranslations('title', $titles);
        $copy->save();

        $saved = static::query()->where('slug', $copy->slug)->firstOrFail();
        $saved->services()->sync($this->services()->pluck('services.id')->all());

        foreach ($this->images()->orderBy('display_order')->orderBy('id')->get() as $image) {
            $imageCopy = $image->replicate();
            $imageCopy->portfolio_project_id = $saved->getKey();
            $imageCopy->save();
        }

        return $saved;
    }

    public static function availableSlug(string $slug): string
    {
        $base = mb_substr($slug, 0, 110).'-copy';
        $candidate = $base;
        $suffix = 2;

        while (static::withTrashed()->where('slug', $candidate)->exists()) {
            $candidate = mb_substr($base, 0, 114).'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
