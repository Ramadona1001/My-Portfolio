@extends('layouts.detail')

@section('main')
    @include('partials.detail.breadcrumb', ['items' => [
        ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
        ['url' => localized_url('/#portfolio'), 'label' => __('portfolio.nav.portfolio')],
        ['label' => $project->getTranslation('title', app()->getLocale())],
    ]])

    <section class="detail-hero">
        <div class="container">
            <div class="detail-hero-image" data-aos="zoom-in">
                <img src="{{ media_url($project, 'featured', $project->featured_image, 'webp') }}" alt="{{ $project->getTranslation('title', app()->getLocale()) }} project showcase" width="1200" height="675" loading="eager">
            </div>
            <div class="detail-meta-row" data-aos="fade-up">
                @if($project->category)
                    <span class="detail-meta-badge">
                        <i class="fas fa-folder"></i>
                        <span>{{ $project->category->getTranslation('name', app()->getLocale()) }}</span>
                    </span>
                @endif
                @if($project->year)
                    <span class="detail-meta-badge">
                        <i class="fas fa-calendar"></i>
                        <span>{{ $project->year }}</span>
                    </span>
                @endif
                @if($project->getTranslation('role', app()->getLocale()))
                    <span class="detail-meta-badge">
                        <i class="fas fa-user"></i>
                        <span>{{ $project->getTranslation('role', app()->getLocale()) }}</span>
                    </span>
                @endif
            </div>
            <h1 class="detail-title" data-aos="fade-up">{{ $project->getTranslation('title', app()->getLocale()) }}</h1>
            <p class="detail-lead" data-aos="fade-up">{{ $project->getTranslation('short_description', app()->getLocale()) }}</p>
            <div class="detail-actions" data-aos="fade-up">
                @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" class="btn btn-primary btn-glow" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt me-2" aria-hidden="true"></i>{{ __('portfolio.detail.liveDemo') }}
                    </a>
                @endif
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-github me-2" aria-hidden="true"></i>{{ __('portfolio.detail.viewGithub') }}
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
                        ['key' => 'overview', 'icon' => 'fa-info-circle'],
                        ['key' => 'challenge', 'icon' => 'fa-exclamation-triangle'],
                        ['key' => 'solution', 'icon' => 'fa-lightbulb'],
                    ] as $block)
                        @if($project->getTranslation($block['key'], app()->getLocale()))
                            <div class="detail-block" data-aos="fade-up">
                                <h2><i class="fas {{ $block['icon'] }}"></i> {{ __('portfolio.detail.'.$block['key']) }}</h2>
                                <p>{{ $project->getTranslation($block['key'], app()->getLocale()) }}</p>
                            </div>
                        @endif
                    @endforeach

                    @if(collect(['feature_1', 'feature_2', 'feature_3', 'feature_4'])->some(fn ($f) => $project->getTranslation($f, app()->getLocale())))
                        <div class="detail-block" data-aos="fade-up">
                            <h2><i class="fas fa-star"></i> {{ __('portfolio.detail.features') }}</h2>
                            <ul class="detail-list">
                                @foreach(['feature_1', 'feature_2', 'feature_3', 'feature_4'] as $feature)
                                    @if($project->getTranslation($feature, app()->getLocale()))
                                        <li><i class="fas fa-check"></i><span>{{ $project->getTranslation($feature, app()->getLocale()) }}</span></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($project->getTranslation('results_summary', app()->getLocale()) || $project->results->isNotEmpty())
                        <div class="detail-block" data-aos="fade-up">
                            <h2><i class="fas fa-chart-line"></i> {{ __('portfolio.detail.results') }}</h2>
                            @if($project->getTranslation('results_summary', app()->getLocale()))
                                <p>{{ $project->getTranslation('results_summary', app()->getLocale()) }}</p>
                            @endif
                            @if($project->results->isNotEmpty())
                                <div class="detail-results">
                                    @foreach($project->results as $result)
                                        <div class="detail-result-item glass-card">
                                            <span class="result-value">{{ $result->getTranslation('value', app()->getLocale()) }}</span>
                                            <span class="result-label">{{ $result->getTranslation('label', app()->getLocale()) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="detail-sidebar">
                        <div class="detail-info-card glass-card" data-aos="fade-left">
                            <h3>{{ __('portfolio.detail.projectInfo') }}</h3>
                            @foreach(['client', 'duration', 'role', 'industry'] as $field)
                                @if($project->getTranslation($field, app()->getLocale()))
                                    <div class="detail-info-item">
                                        <span>{{ __('portfolio.detail.'.$field) }}</span>
                                        <span>{{ $project->getTranslation($field, app()->getLocale()) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        @if($project->tags->isNotEmpty())
                            <div class="detail-info-card glass-card" data-aos="fade-left" data-aos-delay="100">
                                <h3>{{ __('portfolio.detail.techStack') }}</h3>
                                <div class="detail-tech-tags">
                                    @foreach($project->tags as $tag)
                                        <span>{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($project->relatedProjects->isNotEmpty())
        <section class="detail-related bg-section">
            <div class="container">
                <div class="detail-related-header" data-aos="fade-up">
                    <h2>{{ __('portfolio.detail.relatedProjects') }}</h2>
                </div>
                <div class="row g-4">
                    @foreach($project->relatedProjects as $related)
                        <div class="col-md-6" data-aos="fade-up">
                            <a href="{{ route('projects.show', $related) }}" class="related-card glass-card">
                                <img src="{{ media_url($related, 'card', $related->card_image, 'webp') }}" alt="{{ $related->getTranslation('title', app()->getLocale()) }}" loading="lazy" width="600" height="400">
                                <div class="related-card-body">
                                    <h3>{{ $related->getTranslation('title', app()->getLocale()) }}</h3>
                                    <p>{{ $related->getTranslation('short_description', app()->getLocale()) }}</p>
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
