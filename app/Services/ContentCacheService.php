<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class ContentCacheService
{
    public function flushHome(): void
    {
        foreach (['en', 'ar'] as $locale) {
            Cache::forget("homepage.{$locale}");
        }

        Cache::forget('projects.total');

        foreach ([
            'home.profile',
            'home.profile_highlights',
            'home.hero_stats',
            'home.hero_typing',
            'home.statistics',
            'home.services',
            'home.skills',
            'home.techstack',
            'home.projects',
            'home.testimonials',
            'home.experience',
            'home.pricing',
            'home.posts',
            'site.settings',
            'site.profile',
            'homepage.sections',
        ] as $key) {
            Cache::forget($key);
        }

        Cache::forget('site.configuration');

        foreach (['hero', 'contact', 'footer', 'all'] as $context) {
            Cache::forget("home.social_links.{$context}");
        }

        \App\Services\MenuService::flushCache();
        \App\Models\SiteConfiguration::flushCache();
    }

    public function flushProject(string $slug): void
    {
        foreach (['en', 'ar'] as $locale) {
            Cache::forget("project.{$slug}.{$locale}");
        }

        $this->flushHome();
    }

    public function flushPost(string $slug): void
    {
        foreach (['en', 'ar'] as $locale) {
            Cache::forget("post.{$slug}.{$locale}");
        }

        $this->flushHome();
    }
}
