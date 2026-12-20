@php $locale = app()->getLocale(); @endphp
<article class="blog-card glass-card h-100">
    <a href="{{ blog_post_url($post) }}">
        <img src="{{ media_url($post, 'featured', $post->featured_image, 'webp') ?? asset('assets/images/blog/blog-1.jpg') }}"
             alt="{{ $post->getTranslation('featured_image_alt', $locale) ?: $post->getTranslation('title', $locale) }}"
             loading="lazy">
    </a>
    <div class="p-3">
        @if($post->category)
            <a href="{{ blog_category_url($post->category) }}" class="blog-category-tag">{{ $post->category->getTranslation('name', $locale) }}</a>
        @endif
        <h2 class="h5 mt-2"><a href="{{ blog_post_url($post) }}">{{ $post->getTranslation('title', $locale) }}</a></h2>
        <p class="text-muted small">{{ $post->getTranslation('excerpt', $locale) }}</p>
    </div>
</article>