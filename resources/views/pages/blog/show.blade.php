@extends('layouts.detail')

@section('main')
    @php
        $locale = app()->getLocale();
        $title = $post->getTranslation('title', $locale);
        $lead = $post->getTranslation('intro', $locale, false)
            ?: $post->getTranslation('excerpt', $locale, false);
        $bodyHtml = $post->getTranslation('body', $locale, false) ?? '';
        $hasRichBody = filled(strip_tags($bodyHtml));
        $article = $hasRichBody ? prepare_blog_article_body($bodyHtml) : ['content' => '', 'toc' => []];
        $featuredUrl = media_url($post, 'featured', $post->featured_image, 'webp');
        $imageAlt = $post->getTranslation('featured_image_alt', $locale, false) ?: $title;
    @endphp

    @include('partials.detail.breadcrumb', ['items' => [
        ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
        ['url' => route('blog.index'), 'label' => __('portfolio.nav.blog')],
        ['label' => $title],
    ]])

    <section class="blog-detail-hero">
        <div class="container">
            @if($featuredUrl)
                <div class="detail-hero-image blog-detail-cover" data-aos="zoom-in">
                    <img src="{{ $featuredUrl }}" alt="{{ $imageAlt }}" width="1200" height="675" loading="eager" fetchpriority="high">
                </div>
            @endif

            <div class="blog-detail-meta" data-aos="fade-up">
                @if($post->category)
                    <a href="{{ blog_category_url($post->category) }}" class="blog-category-tag">
                        {{ $post->category->getTranslation('name', $locale) }}
                    </a>
                @endif
                @if($post->published_at)
                    <span>
                        <i class="far fa-calendar" aria-hidden="true"></i>
                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('M d, Y') }}</time>
                    </span>
                @endif
                <span><i class="far fa-clock" aria-hidden="true"></i> {{ $post->readTimeLabel() }}</span>
                <span><i class="far fa-user" aria-hidden="true"></i> {{ $post->authorName() }}</span>
                @if(($post->views_count ?? 0) > 0)
                    <span><i class="far fa-eye" aria-hidden="true"></i> {{ number_format($post->views_count) }}</span>
                @endif
            </div>

            <h1 class="detail-title blog-detail-title" data-aos="fade-up">{{ $title }}</h1>

            @if($lead)
                <p class="detail-lead blog-detail-lead" data-aos="fade-up">{{ $lead }}</p>
            @endif
        </div>
    </section>

    <section class="blog-article">
        <div class="container">
            <div class="blog-article-layout">
                @if(count($article['toc']) > 1)
                    <aside class="blog-article-nav legal-page-nav" data-aos="fade-right">
                        <div class="legal-page-nav-card glass-card">
                            <h2 class="legal-page-nav-title">{{ __('portfolio.blog.onThisPage') }}</h2>
                            <nav aria-label="{{ __('portfolio.blog.onThisPage') }}">
                                <ul class="legal-page-toc blog-article-toc">
                                    @foreach($article['toc'] as $item)
                                        <li class="{{ $item['level'] === 3 ? 'is-sub' : '' }}">
                                            <a href="#{{ $item['id'] }}">{{ $item['label'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                        </div>
                    </aside>
                @endif

                <article class="blog-article-content glass-card blog-prose legal-prose" data-aos="fade-up">
                    @if($hasRichBody)
                        {!! $article['content'] !!}
                    @elseif(post_has_legacy_body($post, $locale))
                        @include('pages.blog.partials.legacy-body', ['post' => $post])
                    @else
                        <p class="blog-article-empty">{{ __('portfolio.blog.contentComingSoon') }}</p>
                    @endif

                    @if($post->tags->isNotEmpty())
                        <div class="blog-tags">
                            @foreach($post->tags as $tag)
                                <a href="{{ blog_tag_url($tag) }}">{{ $tag->displayName($locale) }}</a>
                            @endforeach
                        </div>
                    @endif

                    <div class="blog-author-box glass-card">
                        <img src="{{ $post->authorImage() }}" alt="{{ $post->authorName() }}" width="64" height="64" loading="lazy">
                        <div>
                            <cite>{{ $post->authorName() }}</cite>
                            <span>{{ $post->authorBio($locale) }}</span>
                        </div>
                    </div>

                    @if(isset($prevPost) || isset($nextPost))
                        <nav class="blog-post-pager" aria-label="{{ __('portfolio.blog.articleNavigation') }}">
                            @if(isset($prevPost) && $prevPost)
                                <a class="blog-post-pager-link blog-post-pager-prev" href="{{ blog_post_url($prevPost) }}">
                                    <span class="blog-post-pager-label">{{ __('portfolio.blog.previousArticle') }}</span>
                                    <span class="blog-post-pager-title">{{ $prevPost->getTranslation('title', $locale) }}</span>
                                </a>
                            @endif
                            @if(isset($nextPost) && $nextPost)
                                <a class="blog-post-pager-link blog-post-pager-next" href="{{ blog_post_url($nextPost) }}">
                                    <span class="blog-post-pager-label">{{ __('portfolio.blog.nextArticle') }}</span>
                                    <span class="blog-post-pager-title">{{ $nextPost->getTranslation('title', $locale) }}</span>
                                </a>
                            @endif
                        </nav>
                    @endif
                </article>
            </div>
        </div>
    </section>

    @if($post->relatedPosts->isNotEmpty())
        <section class="detail-related bg-section">
            <div class="container">
                <div class="detail-related-header" data-aos="fade-up">
                    <h2>{{ __('portfolio.detail.relatedArticles') }}</h2>
                </div>
                <div class="row g-4">
                    @foreach($post->relatedPosts as $related)
                        <div class="col-md-6" data-aos="fade-up">
                            <a href="{{ blog_post_url($related) }}" class="related-card glass-card">
                                <img src="{{ media_url($related, 'featured', $related->featured_image, 'webp') }}" alt="{{ $related->getTranslation('title', $locale) }}" loading="lazy" width="600" height="400">
                                <div class="related-card-body">
                                    <h3>{{ $related->getTranslation('title', $locale) }}</h3>
                                    <p>{{ $related->getTranslation('excerpt', $locale) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.detail.footer', ['type' => 'blog', 'activeSection' => 'blog', 'profileName' => $profileName ?? null])
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.blog-article-toc a, .legal-page-toc a').forEach((link) => {
            link.addEventListener('click', (event) => {
                const target = document.querySelector(link.getAttribute('href'));
                if (!target) return;
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.replaceState(null, '', link.getAttribute('href'));
            });
        });
    </script>
@endpush