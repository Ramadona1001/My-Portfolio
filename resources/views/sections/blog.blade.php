<!-- Blog Preview Section -->
<section id="blog" class="section-padding bg-section" aria-labelledby="blog-title">
    <div class="container">
        <x-section-header :section="$section" />
        @if(!$section?->getTranslation('title', app()->getLocale(), false))
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">{{ __('portfolio.blog.badge') }}</span>
                <h2 id="blog-title" class="section-title">{{ __('portfolio.blog.title') }}</h2>
                <p class="section-subtitle">{{ __('portfolio.blog.subtitle') }}</p>
            </div>
        @endif

        <div class="row g-4 mt-4">
            @foreach($posts as $index => $post)
                @php $locale = app()->getLocale(); @endphp
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <article class="blog-card glass-card h-100">
                        <a href="{{ route('blog.show', $post) }}" class="blog-image">
                            <img src="{{ media_url($post, 'featured', $post->featured_image, 'webp') }}" alt="{{ $post->getTranslation('title', $locale) }}" width="600" height="400" loading="lazy">
                        </a>
                        <div class="blog-content">
                            @if($post->category)
                                <span class="blog-category">{{ $post->category->getTranslation('name', $locale) }}</span>
                            @endif
                            @if($post->published_at)
                                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('M d, Y') }}</time>
                            @endif
                            <h3><a href="{{ route('blog.show', $post) }}">{{ $post->getTranslation('title', $locale) }}</a></h3>
                            <p>{{ $post->getTranslation('excerpt', $locale) }}</p>
                            <a href="{{ route('blog.show', $post) }}" class="blog-read-more">{{ __('portfolio.blog.readMore') }} <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
