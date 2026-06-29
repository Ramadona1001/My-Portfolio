@props(['project'])

@php $locale = app()->getLocale(); @endphp

<article class="portfolio-card h-100">
    <div class="portfolio-image">
        <a href="{{ route('projects.show', $project) }}">
            <img src="{{ media_url($project, 'card', $project->card_image, 'webp') }}" alt="{{ $project->getTranslation('title', $locale) }}" width="600" height="400" loading="lazy">
        </a>
        <div class="portfolio-overlay">
            <div class="portfolio-links">
                <a href="{{ route('projects.show', $project) }}" aria-label="{{ $project->getTranslation('title', $locale) }} Details"><i class="fas fa-eye"></i></a>
                @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $project->getTranslation('title', $locale) }} Live Demo"><i class="fas fa-external-link-alt"></i></a>
                @endif
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $project->getTranslation('title', $locale) }} GitHub"><i class="fab fa-github"></i></a>
                @endif
            </div>
        </div>
    </div>
    <div class="portfolio-content glass-card">
        <h3><a href="{{ route('projects.show', $project) }}">{{ $project->getTranslation('title', $locale) }}</a></h3>
        <p>{{ $project->getTranslation('short_description', $locale) }}</p>
        @if($project->tags->isNotEmpty())
            <div class="portfolio-tags">
                @foreach($project->tags as $tag)
                    <span>{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif
        <a href="{{ route('projects.show', $project) }}" class="portfolio-view-details">
            {{ __('portfolio.detail.viewProject') }}<i class="fas fa-arrow-right"></i>
        </a>
    </div>
</article>
