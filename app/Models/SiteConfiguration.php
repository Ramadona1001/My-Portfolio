<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class SiteConfiguration extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;

    public array $translatable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
        'loader_tag',
        'loader_brand',
        'loader_status',
        'nav_hire_label',
        'footer_description',
        'footer_quick_links_heading',
        'footer_services_heading',
        'footer_contact_heading',
        'footer_rights',
    ];

    protected $fillable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
        'robots',
        'loader_tag',
        'loader_brand',
        'loader_status',
        'loader_enabled',
        'brand_initials',
        'use_logo',
        'nav_hire_label',
        'footer_privacy_url',
        'footer_terms_url',
        'footer_show_newsletter',
        'footer_show_services',
        'use_footer_logo',
    ];

    protected function casts(): array
    {
        return [
            'loader_enabled' => 'boolean',
            'use_logo' => 'boolean',
            'footer_show_newsletter' => 'boolean',
            'footer_show_services' => 'boolean',
            'use_footer_logo' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }

    public static function flushCache(): void
    {
        Cache::forget('site.configuration');
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());

        static::saved(fn () => app(\App\Services\ContentCacheService::class)->flushHome());
        static::deleted(fn () => app(\App\Services\ContentCacheService::class)->flushHome());
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
        $this->addMediaCollection('favicon')->singleFile();
        $this->addMediaCollection('footer_logo')->singleFile();
        $this->addMediaCollection('og_image')->singleFile();
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('webp')->format('webp')->nonQueued();
    }
}
