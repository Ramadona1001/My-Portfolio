<?php

namespace App\Models;

use App\Support\HomepageSectionRegistry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class HomepageSection extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;

    public array $translatable = ['badge', 'title', 'subtitle'];

    protected $fillable = [
        'key',
        'badge',
        'title',
        'subtitle',
        'settings',
        'is_enabled',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'is_enabled' => 'boolean',
        ];
    }

    public static function cachedOrdered(): \Illuminate\Support\Collection
    {
        return Cache::remember('homepage.sections', 3600, function () {
            return static::query()
                ->where('is_enabled', true)
                ->orderBy('sort_order')
                ->get()
                ->keyBy('key');
        });
    }

    public static function flushCache(): void
    {
        Cache::forget('homepage.sections');
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    public function registerMediaCollections(): void
    {
        foreach (HomepageSectionRegistry::mediaCollections($this->key) as $name => $config) {
            $collection = $this->addMediaCollection($name);

            if ($config['single'] ?? true) {
                $collection->singleFile();
            }
        }
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('thumb')
            ->width(400)
            ->height(400)
            ->sharpen(10)
            ->format('webp')
            ->nonQueued();
    }

    public function sectionLabel(): string
    {
        return HomepageSectionRegistry::label($this->key);
    }
}
