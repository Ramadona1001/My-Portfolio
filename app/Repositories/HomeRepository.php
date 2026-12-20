<?php

namespace App\Repositories;

use App\Models\ExperienceItem;
use App\Models\HeroStat;
use App\Models\HeroTypingPhrase;
use App\Models\Post;
use App\Models\PricingPlan;
use App\Models\Profile;
use App\Models\ProfileHighlight;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Statistic;
use App\Models\TechStackItem;
use App\Models\Testimonial;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class HomeRepository
{
    public function profile(): ?Profile
    {
        return Cache::remember('home.profile', 3600, fn () => Profile::query()->first());
    }

    public function profileHighlights(): Collection
    {
        return Cache::remember('home.profile_highlights', 3600, fn () => ProfileHighlight::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get());
    }

    public function heroStats(): Collection
    {
        return Cache::remember('home.hero_stats', 3600, fn () => HeroStat::query()->orderBy('sort_order')->get());
    }

    public function heroTypingPhrases(): Collection
    {
        return Cache::remember('home.hero_typing', 3600, fn () => HeroTypingPhrase::query()->orderBy('sort_order')->get());
    }

    public function socialLinks(string $context = 'all'): Collection
    {
        return Cache::remember("home.social_links.{$context}", 3600, function () use ($context) {
            $query = SocialLink::query()->orderBy('sort_order');

            return match ($context) {
                'hero' => $query->where('show_in_hero', true)->get(),
                'contact' => $query->where('show_in_contact', true)->get(),
                'footer' => $query->where('show_in_footer', true)->get(),
                default => $query->get(),
            };
        });
    }

    public function statistics(): Collection
    {
        return Cache::remember('home.statistics', 3600, fn () => Statistic::query()->orderBy('sort_order')->get());
    }

    public function services(): Collection
    {
        return Cache::remember('home.services', 3600, fn () => Service::query()
            ->with('features')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get());
    }

    public function skills(): Collection
    {
        return Cache::remember('home.skills', 3600, fn () => Skill::query()->orderBy('sort_order')->get());
    }

    public function techStack(): Collection
    {
        return Cache::remember('home.techstack', 3600, fn () => TechStackItem::query()->orderBy('sort_order')->get());
    }

    public function projects(): Collection
    {
        app(\App\Services\PortfolioLegacySyncService::class)->syncIfEmpty();

        return Cache::remember('home.projects', 3600, function () {
            $base = PortfolioProject::query()
                ->select([
                    'id',
                    'slug',
                    'title',
                    'summary',
                    'project_url',
                    'cover_image',
                    'display_order',
                    'is_featured',
                ])
                ->with(['services:id,slug,title'])
                ->published();

            $query = (clone $base)->featured()->exists()
                ? $base->featured()
                : $base;

            return $query->ordered()->limit(12)->get();
        });
    }

    public function testimonials(): Collection
    {
        return Cache::remember('home.testimonials', 3600, fn () => Testimonial::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get());
    }

    public function experience(): Collection
    {
        return Cache::remember('home.experience', 3600, fn () => ExperienceItem::query()->orderBy('sort_order')->get());
    }

    public function pricingPlans(): Collection
    {
        return Cache::remember('home.pricing', 3600, fn () => PricingPlan::query()
            ->with('features')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get());
    }

    public function posts(): Collection
    {
        return Cache::remember('home.posts', 3600, fn () => Post::query()
            ->with(['category', 'slugs'])
            ->publicForLocale(app()->getLocale())
            ->orderedForListing()
            ->limit(3)
            ->get());
    }
}
