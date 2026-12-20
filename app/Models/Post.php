<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\RegistersWebpConversions;
use App\Services\BlogSlugService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Post extends Model implements HasMedia
{
    protected $attributes = [
        'status' => 'draft',
    ];

    use HasSeo;
    use HasTranslations;
    use InteractsWithMedia;
    use RegistersWebpConversions;
    use SoftDeletes;

    public array $translatable = [
        'title',
        'excerpt',
        'intro',
        'body',
        'heading_1',
        'heading_2',
        'paragraph_1',
        'paragraph_2',
        'paragraph_3',
        'paragraph_4',
        'list_item_1',
        'list_item_2',
        'list_item_3',
        'quote',
        'read_time_label',
        'focus_keyword',
        'featured_image_alt',
    ];

    protected $fillable = [
        'slug',
        'status',
        'category_id',
        'author_id',
        'blog_author_id',
        'author_name',
        'author_image',
        'title',
        'excerpt',
        'intro',
        'body',
        'heading_1',
        'heading_2',
        'paragraph_1',
        'paragraph_2',
        'paragraph_3',
        'paragraph_4',
        'list_item_1',
        'list_item_2',
        'list_item_3',
        'quote',
        'focus_keyword',
        'featured_image',
        'featured_image_alt',
        'read_time_minutes',
        'read_time_label',
        'published_at',
        'scheduled_at',
        'locale_published',
        'is_published',
        'is_featured',
        'is_pinned',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'is_pinned' => 'boolean',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'locale_published' => 'array',
            'views_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function blogAuthor(): BelongsTo
    {
        return $this->belongsTo(BlogAuthor::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function slugs(): HasMany
    {
        return $this->hasMany(PostSlug::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(PostRevision::class)->latest();
    }

    public function relatedPosts(): BelongsToMany
    {
        return $this->belongsToMany(
            Post::class,
            'post_related',
            'post_id',
            'related_post_id'
        )->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function scopePublicForLocale(Builder $query, string $locale): Builder
    {
        return $query
            ->where(function (Builder $statusQuery) {
                $statusQuery->where('status', PostStatus::Published)
                    ->orWhere(function (Builder $scheduled) {
                        $scheduled->where('status', PostStatus::Scheduled)
                            ->whereNotNull('scheduled_at')
                            ->where('scheduled_at', '<=', now());
                    });
            })
            ->where(function (Builder $localeQuery) use ($locale) {
                $localeQuery->where('locale_published->'.$locale, true)
                    ->orWhereNull('locale_published');
            });
    }

    public function scopeOrderedForListing(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_pinned')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at');
    }

    public function isLocalePublished(string $locale): bool
    {
        $map = $this->locale_published ?? [];

        if (array_key_exists($locale, $map)) {
            return (bool) $map[$locale];
        }

        return $this->status === PostStatus::Published;
    }

    public function slugForLocale(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return app(BlogSlugService::class)->slugForLocale($this, $locale);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        $locale = app()->getLocale();

        $post = static::query()
            ->publicForLocale($locale)
            ->whereHas('slugs', fn (Builder $q) => $q->where('locale', $locale)->where('slug', $value))
            ->first();

        if ($post) {
            return $post;
        }

        return static::query()
            ->publicForLocale($locale)
            ->where('slug', $value)
            ->first();
    }

    public function authorName(): string
    {
        return $this->blogAuthor?->name
            ?? $this->author_name
            ?? $this->author?->name
            ?? __('portfolio.profile.default_name', [], app()->getLocale())
            ?? 'Alex Morgan';
    }

    public function authorBio(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        $bio = $this->blogAuthor?->getTranslation('bio', $locale, false);

        if (is_string($bio) && $bio !== '') {
            return $bio;
        }

        return __('portfolio.blog.authorBio');
    }

    public function authorImage(): string
    {
        $path = $this->blogAuthor?->profile_image
            ?? $this->author_image
            ?? 'assets/images/profile.jpg';

        return media_url($this, 'author', $path, 'thumb') ?? asset($path);
    }

    public function readTimeLabel(): string
    {
        $locale = app()->getLocale();

        if ($this->getTranslation('read_time_label', $locale, false)) {
            return $this->getTranslation('read_time_label', $locale);
        }

        return $this->read_time_minutes.' '.__('portfolio.blog.readTime', [], $locale);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')->singleFile();
        $this->addMediaCollection('author')->singleFile();
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->registerDefaultWebpConversions($media);
    }
}