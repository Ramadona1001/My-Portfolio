@extends('layouts.detail')

@section('main')
    @php
        $locale = app()->getLocale();
        $cover = portfolio_asset_url($project->cover_image) ?? asset('assets/images/portfolio/project-1.jpg');
        $year = $project->completed_on?->format('Y');
        $relatedProjects = $relatedProjects ?? collect();
    @endphp

    @include('partials.detail.breadcrumb', ['items' => [
        ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
        ['url' => localized_url('/#portfolio'), 'label' => __('portfolio.nav.portfolio')],
        ['label' => $project->getTranslation('title', $locale)],
    ]])

    <section class="detail-hero">
        <div class="container">
            <div class="detail-hero-image" data-aos="zoom-in">
                <img src="{{ $cover }}" alt="{{ $project->getTranslation('title', $locale) }}" width="1200" height="675" loading="eager">
            </div>
            <div class="detail-meta-row" data-aos="fade-up">
                @foreach($project->services as $service)
                    <span class="detail-meta-badge">
                        <i class="fas fa-folder"></i>
                        <span>{{ $service->getTranslation('title', $locale) }}</span>
                    </span>
                @endforeach
                @if($year)
                    <span class="detail-meta-badge">
                        <i class="fas fa-calendar"></i>
                        <span>{{ $year }}</span>
                    </span>
                @endif
                @if($project->client_name)
                    <span class="detail-meta-badge">
                        <i class="fas fa-user"></i>
                        <span>{{ $project->client_name }}</span>
                    </span>
                @endif
            </div>
            <h1 class="detail-title" data-aos="fade-up">{{ $project->getTranslation('title', $locale) }}</h1>
            <p class="detail-lead" data-aos="fade-up">{{ $project->getTranslation('summary', $locale) }}</p>
            <div class="detail-actions" data-aos="fade-up">
                @if($project->project_url)
                    <a href="{{ $project->project_url }}" class="btn btn-primary btn-glow" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt me-2" aria-hidden="true"></i>{{ __('portfolio.detail.liveDemo') }}
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="detail-content-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    @foreach([
                        ['key' => 'challenge', 'icon' => 'fa-exclamation-triangle'],
                        ['key' => 'solution', 'icon' => 'fa-lightbulb'],
                        ['key' => 'outcome', 'icon' => 'fa-chart-line', 'label' => 'results'],
                    ] as $block)
                        @if($project->getTranslation($block['key'], $locale))
                            <div class="detail-block" data-aos="fade-up">
                                <h2>
                                    <i class="fas {{ $block['icon'] }}"></i>
                                    {{ __('portfolio.detail.'.($block['label'] ?? $block['key'])) }}
                                </h2>
                                <p>{{ $project->getTranslation($block['key'], $locale) }}</p>
                            </div>
                        @endif
                    @endforeach

                    @if($project->images->isNotEmpty())
                        <div class="detail-block" data-aos="fade-up">
                            <h2><i class="fas fa-images"></i> {{ __('portfolio.detail.gallery', [], $locale) ?: 'Gallery' }}</h2>
                            <div class="row g-3">
                                @foreach($project->images as $image)
                                    <div class="col-md-6">
                                        <img src="{{ portfolio_asset_url($image->path) }}"
                                             alt="{{ $image->getTranslation('alt', $locale) ?: $project->getTranslation('title', $locale) }}"
                                             class="img-fluid rounded"
                                             loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="detail-sidebar">
                        <div class="detail-info-card glass-card" data-aos="fade-left">
                            <h3>{{ __('portfolio.detail.projectInfo') }}</h3>
                            @if($project->client_name)
                                <div class="detail-info-item">
                                    <span>{{ __('portfolio.detail.client') }}</span>
                                    <span>{{ $project->client_name }}</span>
                                </div>
                            @endif
                            @if($project->completed_on)
                                <div class="detail-info-item">
                                    <span>{{ __('portfolio.detail.duration') }}</span>
                                    <span>{{ $project->completed_on->format('M Y') }}</span>
                                </div>
                            @endif
                        </div>

                        @if($project->services->isNotEmpty())
                            <div class="detail-info-card glass-card" data-aos="fade-left" data-aos-delay="100">
                                <h3>{{ __('portfolio.detail.techStack') }}</h3>
                                <div class="detail-tech-tags">
                                    @foreach($project->services as $service)
                                        <span>{{ $service->getTranslation('title', $locale) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProjects->isNotEmpty())
        <section class="detail-related bg-section">
            <div class="container">
                <div class="detail-related-header" data-aos="fade-up">
                    <h2>{{ __('portfolio.detail.relatedProjects') }}</h2>
                </div>
                <div class="row g-4">
                    @foreach($relatedProjects as $related)
                        <div class="col-md-6" data-aos="fade-up">
                            <a href="{{ route('projects.show', $related) }}" class="related-card glass-card">
                                <img src="{{ portfolio_asset_url($related->cover_image) ?? asset('assets/images/portfolio/project-1.jpg') }}"
                                     alt="{{ $related->getTranslation('title', $locale) }}"
                                     loading="lazy"
                                     width="600"
                                     height="400">
                                <div class="related-card-body">
                                    <h3>{{ $related->getTranslation('title', $locale) }}</h3>
                                    <p>{{ $related->getTranslation('summary', $locale) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.detail.footer', ['type' => 'project', 'activeSection' => 'portfolio', 'profileName' => $profileName ?? null])
@endsection