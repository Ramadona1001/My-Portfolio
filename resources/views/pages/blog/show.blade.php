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

        $breadcrumbItems = [
            ['url' => localized_url('/'), 'label' => __('portfolio.nav.home'), 'icon' => 'home'],
            ['url' => route('blog.index'), 'label' => __('portfolio.nav.blog')],
        ];
        if ($post->category) {
            $breadcrumbItems[] = [
                'url' => blog_category_url($post->category),
                'label' => $post->category->getTranslation('name', $locale),
            ];
        }
        $breadcrumbItems[] = ['label' => $title];
    @endphp

    <div class="blog-post-page">
        <header class="blog-post-hero">
            <div class="blog-post-hero-glow" aria-hidden="true"></div>
            <div class="container">
                @include('partials.detail.breadcrumb', [
                    'items' => $breadcrumbItems,
                    'variant' => 'glass',
                    'container' => false,
                ])

                <div class="blog-post-hero-grid" data-aos="fade-up">
                    <div class="blog-post-hero-copy">
                        <span class="section-badge">{{ __('portfolio.blog.badge') }}</span>

                        <div class="blog-post-meta-chips">
                            @if($post->category)
                                <a href="{{ blog_category_url($post->category) }}" class="detail-meta-badge blog-post-category-chip">
                                    <i class="fas fa-folder-open" aria-hidden="true"></i>
                                    <span>{{ $post->category->getTranslation('name', $locale) }}</span>
                                </a>
                            @endif
                            @if($post->published_at)
                                <span class="detail-meta-badge">
                                    <i class="far fa-calendar" aria-hidden="true"></i>
                                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('M d, Y') }}</time>
                                </span>
                            @endif
                            <span class="detail-meta-badge">
                                <i class="far fa-clock" aria-hidden="true"></i>
                                <span>{{ $post->readTimeLabel() }}</span>
                            </span>
                            @if(($post->views_count ?? 0) > 0)
                                <span class="detail-meta-badge">
                                    <i class="far fa-eye" aria-hidden="true"></i>
                                    <span>{{ number_format($post->views_count) }}</span>
                                </span>
                            @endif
                        </div>

                        <h1 class="blog-post-title">{{ $title }}</h1>

                        @if($lead)
                            <p class="blog-post-lead">{{ $lead }}</p>
                        @endif

                        <div class="blog-post-hero-author">
                            <img src="{{ $post->authorImage() }}" alt="" width="48" height="48" loading="eager">
                            <div>
                                <span class="blog-post-hero-author-label">{{ __('portfolio.blog.writtenBy') }}</span>
                                <strong>{{ $post->authorName() }}</strong>
                            </div>
                        </div>

                        <div class="blog-post-actions">
                            <a href="{{ route('blog.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                                {{ __('portfolio.blog.allArticles') }}
                            </a>
                        </div>
                    </div>

                    @if($featuredUrl)
                        <figure class="blog-post-hero-media" data-aos="zoom-in" data-aos-delay="100">
                            <div class="blog-post-hero-media-frame">
                                <img src="{{ $featuredUrl }}" alt="{{ $imageAlt }}" width="960" height="540" loading="eager" fetchpriority="high">
                            </div>
                        </figure>
                    @endif
                </div>
            </div>
        </header>

        <section class="blog-post-body" aria-label="{{ $title }}">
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

                    <article class="blog-article-content glass-card blog-prose legal-prose" id="blog-article" data-aos="fade-up">
                        <div class="blog-article-inner">
                            @if($hasRichBody)
                                {!! $article['content'] !!}
                            @elseif(post_has_legacy_body($post, $locale))
                                @include('pages.blog.partials.legacy-body', ['post' => $post])
                            @else
                                <p class="blog-article-empty">{{ __('portfolio.blog.contentComingSoon') }}</p>
                            @endif
                        </div>

                        <footer class="blog-article-footer">
                            @if($post->tags->isNotEmpty())
                                <div class="blog-tags">
                                    <span class="blog-tags-label">{{ __('portfolio.blog.tagsLabel') }}</span>
                                    @foreach($post->tags as $tag)
                                        <a href="{{ blog_tag_url($tag) }}">#{{ $tag->displayName($locale) }}</a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="blog-author-box glass-card">
                                <img src="{{ $post->authorImage() }}" alt="{{ $post->authorName() }}" width="72" height="72" loading="lazy">
                                <div class="blog-author-box-text">
                                    <span class="blog-author-box-eyebrow">{{ __('portfolio.blog.aboutAuthor') }}</span>
                                    <cite>{{ $post->authorName() }}</cite>
                                    <p>{{ $post->authorBio($locale) }}</p>
                                </div>
                            </div>

                            @if(isset($prevPost) || isset($nextPost))
                                <nav class="blog-post-pager" aria-label="{{ __('portfolio.blog.articleNavigation') }}">
                                    @if(isset($prevPost) && $prevPost)
                                        <a class="blog-post-pager-link blog-post-pager-prev" href="{{ blog_post_url($prevPost) }}">
                                            <span class="blog-post-pager-label"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('portfolio.blog.previousArticle') }}</span>
                                            <span class="blog-post-pager-title">{{ $prevPost->getTranslation('title', $locale) }}</span>
                                        </a>
                                    @else
                                        <span class="blog-post-pager-spacer"></span>
                                    @endif
                                    @if(isset($nextPost) && $nextPost)
                                        <a class="blog-post-pager-link blog-post-pager-next" href="{{ blog_post_url($nextPost) }}">
                                            <span class="blog-post-pager-label">{{ __('portfolio.blog.nextArticle') }} <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                                            <span class="blog-post-pager-title">{{ $nextPost->getTranslation('title', $locale) }}</span>
                                        </a>
                                    @endif
                                </nav>
                            @endif
                        </footer>
                    </article>
                </div>
            </div>
        </section>

        @if($post->relatedPosts->isNotEmpty())
            <section class="blog-post-related detail-related bg-section" aria-labelledby="blog-related-heading">
                <div class="container">
                    <div class="detail-related-header" data-aos="fade-up">
                        <h2 id="blog-related-heading">{{ __('portfolio.detail.relatedArticles') }}</h2>
                    </div>
                    <div class="row g-4">
                        @foreach($post->relatedPosts as $related)
                            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                                <a href="{{ blog_post_url($related) }}" class="related-card glass-card blog-related-card">
                                    <img src="{{ media_url($related, 'featured', $related->featured_image, 'webp') }}" alt="{{ $related->getTranslation('title', $locale) }}" loading="lazy" width="600" height="400">
                                    <div class="related-card-body">
                                        @if($related->category)
                                            <span class="blog-related-category">{{ $related->category->getTranslation('name', $locale) }}</span>
                                        @endif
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
    </div>

    @include('partials.detail.footer', ['type' => 'blog', 'activeSection' => 'blog', 'profileName' => $profileName ?? null])
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.blog-article-toc a').forEach((link) => {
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