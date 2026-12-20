<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\PortfolioProject;
use Illuminate\Http\Response;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $sitemap = Sitemap::create();

        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $sitemap->add(
                Url::create(localized_url('/', $locale))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(1.0)
            );

            PortfolioProject::query()->published()->each(function (PortfolioProject $project) use ($sitemap, $locale) {
                $sitemap->add(
                    Url::create(localized_url(route('projects.show', $project, false), $locale))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.8)
                );
            });

            Post::query()->publicForLocale($locale)->with('slugs')->each(function (Post $post) use ($sitemap, $locale) {
                if (! $post->slugForLocale($locale)) {
                    return;
                }

                $sitemap->add(
                    Url::create(blog_post_url($post, $locale))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                        ->setPriority(0.7)
                );
            });

            Page::query()->where('is_published', true)->each(function (Page $page) use ($sitemap, $locale) {
                $sitemap->add(
                    Url::create(localized_url(route('pages.show', $page, false), $locale))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.5)
                );
            });
        }

        return response($sitemap->render(), 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = implode(PHP_EOL, [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
