@extends('layouts.detail')

@section('main')
    @include('partials.detail.breadcrumb', ['items' => [
        ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
        ['label' => __('portfolio.nav.blog')],
    ]])

    <section class="section-padding">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <span class="section-badge">{{ __('portfolio.blog.badge') }}</span>
                <h1 class="section-title">{{ __('portfolio.blog.title') }}</h1>
                <p class="section-subtitle">{{ __('portfolio.blog.subtitle') }}</p>
            </div>

            <div class="row g-4">
                @foreach($posts as $post)
                    @php $locale = app()->getLocale(); @endphp
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <article class="blog-card glass-card h-100">
                            <a href="{{ route('blog.show', $post) }}" class="blog-image">
                                <img src="{{ media_url($post, 'featured', $post->featured_image, 'webp') }}" alt="{{ $post->getTranslation('title', $locale) }}" loading="lazy">
                            </a>
                            <div class="blog-content">
                                @if($post->category)
                                    <span class="blog-category">{{ $post->category->getTranslation('name', $locale) }}</span>
                                @endif
                                <h2 class="h5"><a href="{{ route('blog.show', $post) }}">{{ $post->getTranslation('title', $locale) }}</a></h2>
                                <p>{{ $post->getTranslation('excerpt', $locale) }}</p>
                                <a href="{{ route('blog.show', $post) }}" class="blog-read-more">{{ __('portfolio.blog.readMore') }}</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $posts->links() }}
            </div>
        </div>
    </section>

    @include('partials.detail.footer', ['type' => 'blog', 'activeSection' => 'blog', 'profileName' => $profileName ?? null])
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endpush
