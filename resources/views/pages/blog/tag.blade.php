@extends('layouts.detail')

@section('main')
    @php $locale = app()->getLocale(); @endphp

    <section class="projects-index-hero">
        <div class="container">
            <h1 class="projects-index-title"># {{ $tag->displayName($locale) }}</h1>
            @if($tag->getTranslation('description', $locale))
                <p class="projects-index-subtitle">{{ $tag->getTranslation('description', $locale) }}</p>
            @endif
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-4">
                @forelse($posts as $post)
                    <div class="col-md-6 col-xl-4">
                        @include('pages.blog.partials.card', ['post' => $post])
                    </div>
                @empty
                    <div class="col-12"><p class="text-center text-muted">{{ __('portfolio.blog.empty') }}</p></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $posts->links() }}</div>
        </div>
    </section>
@endsection