@extends('layouts.detail')

@section('main')
    @include('partials.detail.breadcrumb', ['items' => [
        ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
        ['label' => $page->getTranslation('title', app()->getLocale())],
    ]])

    <section class="detail-hero">
        <div class="container">
            <h1 class="detail-title" data-aos="fade-up">{{ $page->getTranslation('title', app()->getLocale()) }}</h1>
        </div>
    </section>

    <section class="blog-article">
        <div class="container">
            <article class="blog-article-content glass-card" data-aos="fade-up">
                {!! $page->getTranslation('content', app()->getLocale()) !!}
            </article>
        </div>
    </section>

    @include('partials.detail.footer', ['type' => 'project', 'activeSection' => 'contact', 'profileName' => $profileName ?? null])
@endsection
