<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\ProfileService;
use App\Services\SeoService;
use Illuminate\Support\Str;

class PageController extends Controller
{
    use SharesSiteContext;

    public function __construct(
        protected SeoService $seo,
        protected ProfileService $profile,
    ) {}

    public function show(Page $page)
    {
        abort_unless($page->is_published, 404);

        $locale = app()->getLocale();
        $title = $page->getTranslation('title', $locale);
        $content = $page->getTranslation('content', $locale);
        $excerpt = Str::limit(strip_tags($content ?? ''), 160);

        $seo = $this->seo->forModel($page, [
            'title' => $title.' | '.$this->profile->name($locale),
            'description' => $excerpt,
            'canonical' => localized_url(route('pages.show', $page, false)),
            'robots' => 'index, follow',
        ]);

        $view = match ($page->template) {
            'legal' => 'pages.templates.legal',
            default => 'pages.templates.default',
        };

        return view($view, $this->siteContext([
            'page' => $page,
            'seo' => $seo,
            'activeNav' => null,
        ]));
    }
}
