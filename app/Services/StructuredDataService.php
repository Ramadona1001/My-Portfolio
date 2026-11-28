<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PortfolioProject;
use App\Models\Project;

class StructuredDataService
{
    public function __construct(protected ProfileService $profile) {}

    public function forPortfolioProject(PortfolioProject $project): array
    {
        $locale = app()->getLocale();

        return [
            '@context' => 'https://schema.org',
            '@type' => $project->schema_type ?: 'CreativeWork',
            'name' => $project->getTranslation('title', $locale),
            'description' => $project->getTranslation('summary', $locale),
            'image' => portfolio_asset_url($project->cover_image),
            'url' => localized_url(route('projects.show', $project, false)),
            'author' => [
                '@type' => 'Person',
                'name' => $this->profile->name($locale),
            ],
            'datePublished' => optional($project->completed_on)?->toDateString(),
        ];
    }

    public function forProject(Project $project): array
    {
        $locale = app()->getLocale();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->getTranslation('title', $locale),
            'description' => $project->getTranslation('short_description', $locale),
            'image' => asset($project->featured_image),
            'url' => localized_url(route('projects.show', $project, false)),
            'author' => [
                '@type' => 'Person',
                'name' => $this->profile->name($locale),
            ],
            'datePublished' => optional($project->published_at)?->toDateString(),
        ];
    }

    public function forPost(Post $post): array
    {
        $locale = app()->getLocale();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->getTranslation('title', $locale),
            'description' => $post->getTranslation('excerpt', $locale) ?: $post->getTranslation('intro', $locale),
            'image' => asset($post->featured_image),
            'url' => localized_url(route('blog.show', $post, false)),
            'datePublished' => optional($post->published_at)?->toDateString(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->authorName(),
            ],
        ];
    }

    public function forHomepage(): array
    {
        $locale = app()->getLocale();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $this->profile->name($locale),
            'url' => localized_url('/'),
            'jobTitle' => __('portfolio.meta.title', [], $locale),
        ];
    }
}
