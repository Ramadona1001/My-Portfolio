<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\RegistersWebpConversions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Project extends Model implements HasMedia
{
    use HasSeo;
    use HasTranslations;
    use InteractsWithMedia;
    use RegistersWebpConversions;
    use SoftDeletes;

    public array $translatable = [
        'title',
        'short_description',
        'overview',
        'challenge',
        'solution',
        'results_summary',
        'feature_1',
        'feature_2',
        'feature_3',
        'feature_4',
        'client',
        'duration',
        'role',
        'industry',
    ];

    protected $fillable = [
        'slug',
        'category_id',
        'title',
        'short_description',
        'overview',
        'challenge',
        'solution',
        'results_summary',
        'feature_1',
        'feature_2',
        'feature_3',
        'feature_4',
        'client',
        'duration',
        'role',
        'industry',
        'year',
        'demo_url',
        'github_url',
        'card_image',
        'featured_image',
        'sort_order',
        'is_featured',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ProjectResult::class)->orderBy('sort_order');
    }

    public function relatedProjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_related',
            'project_id',
            'related_project_id'
        )->withPivot('sort_order')->orderByPivot('sort_order');
    }

    protected static function booted(): void
    {
        $flush = fn (Project $project) => app(\App\Services\ContentCacheService::class)->flushProject($project->slug);

        static::saved($flush);
        static::deleted($flush);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')->singleFile();
        $this->addMediaCollection('card')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->registerDefaultWebpConversions($media);
    }
}
