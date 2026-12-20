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

            <form method="get" class="blog-toolbar glass-card mb-4 p-3" data-aos="fade-up">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label" for="blogSearch">{{ __('portfolio.blog.search') ?? 'Search' }}</label>
                        <input id="blogSearch" type="search" name="q" value="{{ $searchQuery }}" class="form-control" placeholder="{{ __('portfolio.blog.search') ?? 'Search articles' }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">{{ __('portfolio.portfolio.filterLabel') }}</button>
                    </div>
                </div>
            </form>

            @if(isset($featuredPosts) && $featuredPosts->isNotEmpty())
                <div class="mb-5">
                    <h2 class="h4 mb-3">{{ __('portfolio.blog.featured') ?? 'Featured' }}</h2>
                    <div class="row g-4">
                        @foreach($featuredPosts as $post)
                            <div class="col-md-4">@include('pages.blog.partials.card', ['post' => $post])</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($categories->isNotEmpty())
                <div class="portfolio-filter mb-4">
                    <a href="{{ route('blog.index') }}" class="filter-btn {{ empty($activeCategory) ? 'active' : '' }}">{{ __('portfolio.portfolio.filter.all') }}</a>
                    @foreach($categories as $category)
                        <a href="{{ blog_category_url($category) }}" class="filter-btn">{{ $category->getTranslation('name', app()->getLocale()) }}</a>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                @forelse($posts as $post)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        @include('pages.blog.partials.card', ['post' => $post])
                    </div>
                @empty
                    <div class="col-12"><p class="text-center text-muted">{{ __('portfolio.blog.empty') }}</p></div>
                @endforelse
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
