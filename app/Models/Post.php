<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\RegistersWebpConversions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Post extends Model implements HasMedia
{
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
    ];

    protected $fillable = [
        'slug',
        'category_id',
        'author_id',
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
        'featured_image',
        'read_time_minutes',
        'read_time_label',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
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

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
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

    public function authorName(): string
    {
        return $this->author_name
            ?? $this->author?->name
            ?? __('portfolio.profile.default_name', [], app()->getLocale())
            ?? 'Alex Morgan';
    }

    public function authorImage(): string
    {
        return media_url($this, 'author', $this->author_image ?? 'assets/images/profile.jpg', 'thumb')
            ?? asset($this->author_image ?? 'assets/images/profile.jpg');
    }

    public function readTimeLabel(): string
    {
        $locale = app()->getLocale();

        if ($this->getTranslation('read_time_label', $locale, false)) {
            return $this->getTranslation('read_time_label', $locale);
        }

        return $this->read_time_minutes.' '.__('portfolio.blog.readTime', [], $locale);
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
