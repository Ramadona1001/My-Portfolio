<?php

namespace App\Support;

use App\Models\HomepageSection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class HomepageSectionRegistry
{
    public static function keys(): array
    {
        return array_keys(config('homepage-sections', []));
    }

    public static function meta(?string $key): array
    {
        if (! $key) {
            return [];
        }

        return config("homepage-sections.{$key}", []);
    }

    public static function label(?string $key): string
    {
        return static::meta($key)['label'] ?? Str::headline($key ?? 'Section');
    }

    public static function description(?string $key): string
    {
        return static::meta($key)['description'] ?? '';
    }

    public static function anchor(?string $key): string
    {
        return static::meta($key)['anchor'] ?? '#'.$key;
    }

    public static function mediaCollections(?string $key): array
    {
        return static::meta($key)['media'] ?? [];
    }

    public static function hasDirectMedia(?string $key): bool
    {
        return count(static::mediaCollections($key)) > 0;
    }

    public static function hasContentImages(?string $key): bool
    {
        return isset(static::meta($key)['content_images']);
    }

    public static function usesImagesOnSite(?string $key): bool
    {
        return static::hasDirectMedia($key) || static::hasContentImages($key);
    }

    public static function adminUrl(string $resource): ?string
    {
        $map = [
            'profiles' => \App\Filament\Resources\Profiles\ProfileResource::class,
            'hero-typing-phrases' => \App\Filament\Resources\HeroTypingPhrases\HeroTypingPhraseResource::class,
            'hero-stats' => \App\Filament\Resources\HeroStats\HeroStatResource::class,
            'profile-highlights' => \App\Filament\Resources\ProfileHighlights\ProfileHighlightResource::class,
            'statistics' => \App\Filament\Resources\Statistics\StatisticResource::class,
            'services' => \App\Filament\Resources\Services\ServiceResource::class,
            'skills' => \App\Filament\Resources\Skills\SkillResource::class,
            'projects' => \App\Filament\Resources\Projects\ProjectResource::class,
            'testimonials' => \App\Filament\Resources\Testimonials\TestimonialResource::class,
            'experience-items' => \App\Filament\Resources\ExperienceItems\ExperienceItemResource::class,
            'pricing-plans' => \App\Filament\Resources\PricingPlans\PricingPlanResource::class,
            'posts' => \App\Filament\Resources\Posts\PostResource::class,
        ];

        $class = $map[$resource] ?? null;

        return $class ? $class::getUrl('index') : null;
    }

    public static function contentImageStats(?string $key): ?array
    {
        $config = static::meta($key)['content_images'] ?? null;

        if (! $config || ! class_exists($config['model'])) {
            return null;
        }

        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $collection = $config['media_collection'];
        $pathField = $config['path_field'];

        $query = $modelClass::query();

        if (in_array('is_published', (new $modelClass)->getFillable(), true)) {
            $query->where('is_published', true);
        }

        $total = (clone $query)->count();

        $withMedia = (clone $query)->where(function ($q) use ($collection, $pathField) {
            $q->whereHas('media', fn ($media) => $media->where('collection_name', $collection))
                ->orWhereNotNull($pathField)
                ->where($pathField, '!=', '');
        })->count();

        return [
            'total' => $total,
            'with_images' => $withMedia,
            'missing' => max(0, $total - $withMedia),
            'label' => $config['label'],
            'resource' => $config['resource'],
        ];
    }

    public static function directMediaStatus(HomepageSection $section): array
    {
        $collections = static::mediaCollections($section->key);
        $uploaded = 0;
        $required = count($collections);

        foreach (array_keys($collections) as $name) {
            if ($section->hasMedia($name)) {
                $uploaded++;
            }
        }

        return [
            'uploaded' => $uploaded,
            'required' => $required,
            'complete' => $required === 0 || $uploaded === $required,
        ];
    }

    public static function imageStatusLabel(HomepageSection $section): string
    {
        if (static::hasDirectMedia($section->key)) {
            $status = static::directMediaStatus($section);

            return "{$status['uploaded']}/{$status['required']} uploaded";
        }

        if ($stats = static::contentImageStats($section->key)) {
            return "{$stats['with_images']}/{$stats['total']} {$stats['label']} have images";
        }

        return 'No images';
    }

    public static function imageStatusColor(HomepageSection $section): string
    {
        if (static::hasDirectMedia($section->key)) {
            return static::directMediaStatus($section)['complete'] ? 'success' : 'warning';
        }

        if ($stats = static::contentImageStats($section->key)) {
            return $stats['missing'] === 0 ? 'success' : ($stats['with_images'] > 0 ? 'warning' : 'danger');
        }

        return 'gray';
    }

    public static function relatedLinksHtml(?string $key): HtmlString
    {
        $meta = static::meta($key);
        $lines = [];

        foreach ($meta['related'] ?? [] as $item) {
            $url = static::adminUrl($item['resource']);
            if ($url) {
                $lines[] = '<a href="'.e($url).'" class="text-primary-600 underline font-medium">'.e($item['label']).'</a>';
            }
        }

        if ($stats = static::contentImageStats($key)) {
            $url = static::adminUrl($stats['resource']);
            if ($url) {
                $lines[] = '<a href="'.e($url).'" class="text-primary-600 underline font-medium">Manage '.$stats['label'].' ('.$stats['with_images'].'/'.$stats['total'].' with images)</a>';
            }
        }

        if ($lines === []) {
            return new HtmlString('<span class="text-gray-500">No linked content for this section.</span>');
        }

        return new HtmlString('<ul class="list-disc ps-5 space-y-1"><li>'.implode('</li><li>', $lines).'</li></ul>');
    }

    public static function previewUrl(HomepageSection $section): string
    {
        return url('/en'.static::anchor($section->key));
    }
}
