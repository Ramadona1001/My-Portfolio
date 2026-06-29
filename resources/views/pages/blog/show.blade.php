@extends('layouts.detail')

@section('main')
    @include('partials.detail.breadcrumb', ['items' => [
        ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
        ['url' => localized_url('/#blog'), 'label' => __('portfolio.nav.blog')],
        ['label' => $post->getTranslation('title', app()->getLocale())],
    ]])

    <section class="blog-detail-hero">
        <div class="container">
            <div class="detail-hero-image" data-aos="zoom-in">
                <img src="{{ media_url($post, 'featured', $post->featured_image, 'webp') }}" alt="{{ $post->getTranslation('title', app()->getLocale()) }}" width="1200" height="675" loading="eager">
            </div>
            <div class="blog-detail-meta" data-aos="fade-up">
                @if($post->category)
                    <span class="blog-category-tag">{{ $post->category->getTranslation('name', app()->getLocale()) }}</span>
                @endif
                @if($post->published_at)
                    <span><i class="far fa-calendar" aria-hidden="true"></i> <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('M d, Y') }}</time></span>
                @endif
                <span><i class="far fa-clock" aria-hidden="true"></i> {{ $post->readTimeLabel() }}</span>
                <span><i class="far fa-user" aria-hidden="true"></i> {{ $post->authorName() }}</span>
            </div>
            <h1 class="detail-title" data-aos="fade-up">{{ $post->getTranslation('title', app()->getLocale()) }}</h1>
            <p class="detail-lead" data-aos="fade-up">{{ $post->getTranslation('intro', app()->getLocale()) }}</p>
        </div>
    </section>

    <section class="blog-article">
        <div class="container">
            <article class="blog-article-content glass-card" data-aos="fade-up">
                @if($post->getTranslation('heading_1', app()->getLocale()))
                    <h2>{{ $post->getTranslation('heading_1', app()->getLocale()) }}</h2>
                @endif
                @foreach(['paragraph_1', 'paragraph_2'] as $paragraph)
                    @if($post->getTranslation($paragraph, app()->getLocale()))
                        <p>{{ $post->getTranslation($paragraph, app()->getLocale()) }}</p>
                    @endif
                @endforeach
                @if($post->getTranslation('heading_2', app()->getLocale()))
                    <h2>{{ $post->getTranslation('heading_2', app()->getLocale()) }}</h2>
                @endif
                @if($post->getTranslation('paragraph_3', app()->getLocale()))
                    <p>{{ $post->getTranslation('paragraph_3', app()->getLocale()) }}</p>
                @endif
                @if(collect(['list_item_1', 'list_item_2', 'list_item_3'])->some(fn ($item) => $post->getTranslation($item, app()->getLocale())))
                    <ul>
                        @foreach(['list_item_1', 'list_item_2', 'list_item_3'] as $item)
                            @if($post->getTranslation($item, app()->getLocale()))
                                <li>{{ $post->getTranslation($item, app()->getLocale()) }}</li>
                            @endif
                        @endforeach
                    </ul>
                @endif
                @if($post->getTranslation('quote', app()->getLocale()))
                    <blockquote>{{ $post->getTranslation('quote', app()->getLocale()) }}</blockquote>
                @endif
                @if($post->getTranslation('paragraph_4', app()->getLocale()))
                    <p>{{ $post->getTranslation('paragraph_4', app()->getLocale()) }}</p>
                @endif
                @if($post->tags->isNotEmpty())
                    <div class="blog-tags">
                        @foreach($post->tags as $tag)
                            <span>{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
                <div class="blog-author-box glass-card">
                    <img src="{{ $post->authorImage() }}" alt="{{ $post->authorName() }}" width="64" height="64" loading="lazy">
                    <div>
                        <cite>{{ $post->authorName() }}</cite>
                        <span>{{ __('portfolio.blog.authorBio') }}</span>
                    </div>
                </div>
            </article>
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
                            <a href="{{ route('blog.show', $related) }}" class="related-card glass-card">
                                <img src="{{ media_url($related, 'featured', $related->featured_image, 'webp') }}" alt="{{ $related->getTranslation('title', app()->getLocale()) }}" loading="lazy" width="600" height="400">
                                <div class="related-card-body">
                                    <h3>{{ $related->getTranslation('title', app()->getLocale()) }}</h3>
                                    <p>{{ $related->getTranslation('excerpt', app()->getLocale()) }}</p>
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
