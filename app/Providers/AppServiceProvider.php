<?php

namespace App\Providers;

use App\Models\BlogAuthor;
use App\Models\Category;
use App\Models\Post;
use App\Models\ContactMessage;
use App\Models\DynamicComponent;
use App\Models\ExperienceItem;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\HeroStat;
use App\Models\HeroTypingPhrase;
use App\Models\HomepageSection;
use App\Models\Language;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\PricingPlan;
use App\Models\Product;
use App\Models\PortfolioProject;
use App\Models\Profile;
use App\Models\ProfileHighlight;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SeoMeta;
use App\Models\SiteConfiguration;
use App\Models\Skill;
use App\Models\Slider;
use App\Models\SocialLink;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\ContactMessagePolicy;
use App\Policies\PostPolicy;
use App\Policies\ContentPolicy;
use App\Policies\SeoPolicy;
use App\Policies\SettingsPolicy;
use App\Policies\UserPolicy;
use App\Services\ContentCacheService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\MediaLibrary\MediaCollections\Events\CollectionHasBeenClearedEvent;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });

        $contentModels = [
            Category::class,
            DynamicComponent::class,
            ExperienceItem::class,
            Faq::class,
            Gallery::class,
            HeroStat::class,
            HeroTypingPhrase::class,
            HomepageSection::class,
            Language::class,
            Menu::class,
            Menu::class,
            NewsletterSubscriber::class,
            Page::class,
            PricingPlan::class,
            Product::class,
            Profile::class,
            ProfileHighlight::class,
            Section::class,
            Service::class,
            Skill::class,
            Slider::class,
            SocialLink::class,
            SiteConfiguration::class,
            Statistic::class,
            Testimonial::class,
            PortfolioProject::class,
            BlogAuthor::class,
        ];

        foreach ($contentModels as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        Gate::policy(ContactMessage::class, ContactMessagePolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Setting::class, SettingsPolicy::class);
        Gate::policy(SiteConfiguration::class, SettingsPolicy::class);
        Gate::policy(SeoMeta::class, SeoPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        $flushHomeCache = static fn () => app(ContentCacheService::class)->flushHome();

        foreach ($contentModels as $model) {
            $model::saved($flushHomeCache);
            $model::deleted($flushHomeCache);
        }

        Setting::saved($flushHomeCache);
        Setting::deleted($flushHomeCache);
        MenuItem::saved($flushHomeCache);
        MenuItem::deleted($flushHomeCache);
        Menu::saved($flushHomeCache);
        Menu::deleted($flushHomeCache);

        PortfolioProject::saved(function (PortfolioProject $project) {
            app(ContentCacheService::class)->flushProject($project->slug);
        });
        PortfolioProject::deleted(function (PortfolioProject $project) {
            app(ContentCacheService::class)->flushProject($project->slug);
        });

        Event::listen(MediaHasBeenAddedEvent::class, function (MediaHasBeenAddedEvent $event) use ($flushHomeCache) {
            if ($event->media->model instanceof SiteConfiguration) {
                SiteConfiguration::flushCache();
                $flushHomeCache();
            }
        });

        Event::listen(CollectionHasBeenClearedEvent::class, function (CollectionHasBeenClearedEvent $event) use ($flushHomeCache) {
            if ($event->model instanceof SiteConfiguration) {
                SiteConfiguration::flushCache();
                $flushHomeCache();
            }
        });

        Media::deleted(function (Media $media) use ($flushHomeCache) {
            if ($media->model instanceof SiteConfiguration) {
                SiteConfiguration::flushCache();
                $flushHomeCache();
            }
        });

        View::composer([
            'layouts.app',
            'layouts.detail',
            'partials.site.nav',
            'partials.detail.nav',
            'partials.site.loader',
            'partials.site.footer',
        ], function ($view) {
            $siteSettings = app(\App\Services\SiteConfigurationService::class);

            $view->with('siteSettings', $siteSettings);
            $view->with('mainMenuItems', app(\App\Services\MenuService::class)->main());
            $view->with('footerMenuItems', app(\App\Services\MenuService::class)->footer());
            $view->with('faviconUrl', $siteSettings->faviconUrl());
        });
    }
}
