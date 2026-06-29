<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\ProfileService;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use Illuminate\Support\Facades\Cache;

class BlogController extends Controller
{
    use SharesSiteContext;

    public function __construct(
        protected SeoService $seo,
        protected StructuredDataService $structuredData,
        protected ProfileService $profile,
    ) {}

    public function index()
    {
        $posts = Cache::remember('blog.index.'.app()->getLocale(), 3600, fn () => Post::query()
            ->with('category')
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(9));

        $seo = $this->seo->forModel(null, [
            'title' => __('portfolio.nav.blog').' | '.$this->profile->name(),
            'description' => __('portfolio.blog.subtitle'),
            'canonical' => localized_url(route('blog.index', [], false)),
        ]);

        return view('pages.blog.index', $this->siteContext([
            'posts' => $posts,
            'seo' => $seo,
            'activeNav' => 'blog',
        ]));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published, 404);

        $post = Cache::remember(
            "post.{$post->slug}.".app()->getLocale(),
            3600,
            fn () => Post::query()
                ->with(['category', 'tags', 'author', 'relatedPosts.category', 'seo'])
                ->whereKey($post->getKey())
                ->firstOrFail()
        );

        $locale = app()->getLocale();
        $seo = $this->seo->forModel($post, [
            'title' => $post->getTranslation('title', $locale).' | '.$this->profile->name($locale),
            'description' => $post->getTranslation('excerpt', $locale) ?: $post->getTranslation('intro', $locale),
            'og_image' => media_url($post, 'featured', $post->featured_image, 'webp') ?? asset($post->featured_image),
            'canonical' => localized_url(route('blog.show', $post, false)),
            'robots' => 'index, follow',
        ]);

        return view('pages.blog.show', $this->siteContext([
            'post' => $post,
            'seo' => $seo,
            'structuredData' => $this->structuredData->forPost($post),
            'activeNav' => 'blog',
        ]));
    }
}
