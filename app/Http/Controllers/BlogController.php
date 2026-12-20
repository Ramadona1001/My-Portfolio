<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Models\BlogAuthor;
use App\Models\Category;
use App\Models\CategorySlug;
use App\Models\Post;
use App\Models\Tag;
use App\Models\TagSlug;
use App\Services\BlogPostService;
use App\Services\ProfileService;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BlogController extends Controller
{
    use SharesSiteContext;

    public function __construct(
        protected SeoService $seo,
        protected StructuredDataService $structuredData,
        protected ProfileService $profile,
        protected BlogPostService $blogPosts,
    ) {}

    public function index(Request $request)
    {
        $locale = app()->getLocale();
        $cacheKey = 'blog.index.'.$locale.'.'.md5(json_encode($request->query()));

        $posts = Cache::remember($cacheKey, 600, function () use ($request, $locale) {
            $query = Post::query()
                ->with(['category', 'tags', 'slugs'])
                ->publicForLocale($locale);

            if ($search = $request->string('q')->trim()->toString()) {
                $query->where(function ($q) use ($search, $locale) {
                    $q->where("title->{$locale}", 'like', "%{$search}%")
                        ->orWhere("body->{$locale}", 'like', "%{$search}%")
                        ->orWhere("excerpt->{$locale}", 'like', "%{$search}%");
                });
            }

            if ($categorySlug = $request->string('category')->toString()) {
                $categoryIds = CategorySlug::query()->where('locale', $locale)->where('slug', $categorySlug)->pluck('category_id');
                $query->whereIn('category_id', $categoryIds);
            }

            if ($tagSlug = $request->string('tag')->toString()) {
                $tagIds = TagSlug::query()->where('locale', $locale)->where('slug', $tagSlug)->pluck('tag_id');
                $query->whereHas('tags', fn ($q) => $q->whereIn('tags.id', $tagIds));
            }

            if ($status = $request->string('status')->toString()) {
                // Public site ignores non-published filters except featured shortcut
                if ($status === 'featured') {
                    $query->where('is_featured', true);
                }
            }

            $sort = $request->string('sort', 'newest')->toString();
            match ($sort) {
                'oldest' => $query->orderBy('published_at'),
                'title' => $query->orderBy("title->{$locale}"),
                'views' => $query->orderByDesc('views_count'),
                default => $query->orderedForListing(),
            };

            return $query->paginate(9)->withQueryString();
        });

        $featured = Cache::remember('blog.featured.'.$locale, 600, fn () => Post::query()
            ->with(['category', 'slugs'])
            ->publicForLocale($locale)
            ->where('is_featured', true)
            ->orderedForListing()
            ->limit(3)
            ->get());

        $categories = Category::query()->blog()->where('is_active', true)->orderBy('sort_order')->get();
        $tags = Tag::query()->where('is_active', true)->orderBy('name')->limit(40)->get();

        $seo = $this->seo->forModel(null, [
            'title' => __('portfolio.nav.blog').' | '.$this->profile->name(),
            'description' => __('portfolio.blog.subtitle'),
            'canonical' => localized_url(route('blog.index', [], false)),
        ]);

        return view('pages.blog.index', $this->siteContext([
            'posts' => $posts,
            'featuredPosts' => $featured,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => $request->string('category')->toString(),
            'activeTag' => $request->string('tag')->toString(),
            'searchQuery' => $request->string('q')->toString(),
            'seo' => $seo,
            'activeNav' => 'blog',
        ]));
    }

    public function show(Post $post)
    {
        $locale = app()->getLocale();

        abort_unless($post->isLocalePublished($locale), 404);

        $post = Cache::remember(
            "blog.post.{$post->getKey()}.{$locale}",
            600,
            fn () => Post::query()
                ->with(['category.slugs', 'tags.slugs', 'blogAuthor', 'author', 'relatedPosts.category', 'seo', 'slugs'])
                ->whereKey($post->getKey())
                ->firstOrFail()
        );

        $post->incrementViews();

        $hreflang = $this->hreflangAlternates($post);

        $seo = $this->seo->forModel($post, [
            'title' => ($post->seo?->getTranslation('meta_title', $locale, false) ?: $post->getTranslation('title', $locale)).' | '.$this->profile->name($locale),
            'description' => $post->seo?->getTranslation('meta_description', $locale, false) ?: $post->getTranslation('excerpt', $locale) ?: $post->getTranslation('intro', $locale),
            'keywords' => $post->seo?->getTranslation('meta_keywords', $locale, false) ?: $post->getTranslation('focus_keyword', $locale, false),
            'og_image' => media_url($post, 'featured', $post->featured_image, 'webp') ?? asset($post->featured_image),
            'canonical' => blog_post_url($post, $locale),
            'robots' => $post->seo?->robots ?: 'index, follow',
            'hreflang' => $hreflang,
        ]);

        $prev = Post::query()->publicForLocale($locale)->where('published_at', '<', $post->published_at)->orderedForListing()->first();
        $next = Post::query()->publicForLocale($locale)->where('published_at', '>', $post->published_at)->orderBy('published_at')->first();

        return view('pages.blog.show', $this->siteContext([
            'post' => $post,
            'prevPost' => $prev,
            'nextPost' => $next,
            'seo' => $seo,
            'structuredData' => $this->structuredData->forPost($post),
            'breadcrumbSchema' => $this->breadcrumbSchema($post),
            'activeNav' => 'blog',
        ]));
    }

    public function category(string $categorySlug)
    {
        $locale = app()->getLocale();

        $category = Category::query()
            ->blog()
            ->where('is_active', true)
            ->whereHas('slugs', fn ($q) => $q->where('locale', $locale)->where('slug', $categorySlug))
            ->with('slugs')
            ->firstOrFail();

        $posts = Post::query()
            ->with(['category', 'slugs'])
            ->publicForLocale($locale)
            ->where('category_id', $category->getKey())
            ->orderedForListing()
            ->paginate(9);

        $seo = $this->seo->forModel(null, [
            'title' => $category->getTranslation('name', $locale).' | '.__('portfolio.nav.blog'),
            'description' => $category->getTranslation('description', $locale) ?: __('portfolio.blog.subtitle'),
            'canonical' => blog_category_url($category, $locale),
        ]);

        return view('pages.blog.category', $this->siteContext([
            'category' => $category,
            'posts' => $posts,
            'seo' => $seo,
            'activeNav' => 'blog',
        ]));
    }

    public function tag(string $tagSlug)
    {
        $locale = app()->getLocale();

        $tag = Tag::query()
            ->where('is_active', true)
            ->whereHas('slugs', fn ($q) => $q->where('locale', $locale)->where('slug', $tagSlug))
            ->with('slugs')
            ->firstOrFail();

        $posts = Post::query()
            ->with(['category', 'slugs'])
            ->publicForLocale($locale)
            ->whereHas('tags', fn ($q) => $q->whereKey($tag->getKey()))
            ->orderedForListing()
            ->paginate(9);

        $seo = $this->seo->forModel(null, [
            'title' => $tag->displayName($locale).' | '.__('portfolio.nav.blog'),
            'description' => $tag->getTranslation('description', $locale) ?: __('portfolio.blog.subtitle'),
            'canonical' => blog_tag_url($tag, $locale),
        ]);

        return view('pages.blog.tag', $this->siteContext([
            'tag' => $tag,
            'posts' => $posts,
            'seo' => $seo,
            'activeNav' => 'blog',
        ]));
    }

    public function author(string $authorSlug)
    {
        $author = BlogAuthor::query()->where('is_active', true)->where('slug', $authorSlug)->firstOrFail();
        $locale = app()->getLocale();

        $posts = Post::query()
            ->with(['category', 'slugs'])
            ->publicForLocale($locale)
            ->where('blog_author_id', $author->getKey())
            ->orderedForListing()
            ->paginate(9);

        $seo = $this->seo->forModel(null, [
            'title' => $author->name.' | '.__('portfolio.nav.blog'),
            'description' => $author->getTranslation('bio', $locale) ?: __('portfolio.blog.subtitle'),
            'canonical' => localized_url('/blog/author/'.$author->slug, $locale),
        ]);

        return view('pages.blog.author', $this->siteContext([
            'author' => $author,
            'posts' => $posts,
            'seo' => $seo,
            'activeNav' => 'blog',
        ]));
    }

    /**
     * @return array<string, string>
     */
    protected function hreflangAlternates(Post $post): array
    {
        $map = [];

        foreach (['en', 'ar'] as $locale) {
            if (! $post->isLocalePublished($locale)) {
                continue;
            }

            $slug = $post->slugForLocale($locale);
            if ($slug) {
                $map[$locale] = blog_post_url($post, $locale);
            }
        }

        return $map;
    }

    protected function breadcrumbSchema(Post $post): array
    {
        $locale = app()->getLocale();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => __('portfolio.nav.home'),
                    'item' => localized_url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => __('portfolio.nav.blog'),
                    'item' => localized_url(route('blog.index', [], false)),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $post->getTranslation('title', $locale),
                    'item' => blog_post_url($post, $locale),
                ],
            ],
        ];
    }
}