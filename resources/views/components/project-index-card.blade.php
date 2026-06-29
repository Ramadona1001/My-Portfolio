@props(['project'])

@php $locale = app()->getLocale(); @endphp

<article class="project-index-card h-100">
    <div class="project-index-card-media portfolio-image">
        <a href="{{ route('projects.show', $project) }}">
            <img src="{{ media_url($project, 'card', $project->card_image, 'webp') }}"
                 alt="{{ $project->getTranslation('title', $locale) }}"
                 width="600"
                 height="400"
                 loading="lazy">
        </a>

        <div class="project-index-card-badges">
            @if($project->category)
                <span class="project-index-badge">{{ $project->category->getTranslation('name', $locale) }}</span>
            @endif
            @if($project->year)
                <span class="project-index-badge project-index-badge-muted">{{ $project->year }}</span>
            @endif
            @if($project->is_featured)
                <span class="project-index-badge project-index-badge-featured">
                    <i class="fas fa-star" aria-hidden="true"></i>
                    {{ __('portfolio.portfolio.featured') }}
                </span>
            @endif
        </div>

        <div class="portfolio-overlay">
            <div class="portfolio-links">
                <a href="{{ route('projects.show', $project) }}" aria-label="{{ $project->getTranslation('title', $locale) }} Details">
                    <i class="fas fa-eye"></i>
                </a>
                @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $project->getTranslation('title', $locale) }} Live Demo">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                @endif
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $project->getTranslation('title', $locale) }} GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="project-index-card-body glass-card">
        <div class="project-index-card-top">
            <h2 class="project-index-card-title">
                <a href="{{ route('projects.show', $project) }}">{{ $project->getTranslation('title', $locale) }}</a>
            </h2>
            @if($project->demo_url)
                <span class="project-index-live" title="{{ __('portfolio.portfolio.liveSite') }}">
                    <i class="fas fa-circle" aria-hidden="true"></i>
                    {{ __('portfolio.portfolio.liveSite') }}
                </span>
            @endif
        </div>

        <p class="project-index-card-desc">{{ $project->getTranslation('short_description', $locale) }}</p>

        @if($project->tags->isNotEmpty())
            <div class="portfolio-tags">
                @foreach($project->tags->take(3) as $tag)
                    <span>{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        <a href="{{ route('projects.show', $project) }}" class="portfolio-view-details">
            {{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i>
        </a>
    </div>
</article>
