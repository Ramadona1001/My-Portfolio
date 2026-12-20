@extends('layouts.detail')

@section('main')
    @php
        $locale = app()->getLocale();
        $from = $projects->firstItem() ?? 0;
        $to = $projects->lastItem() ?? 0;
    @endphp

    <section class="projects-index-hero">
        <div class="container">
            @include('partials.detail.breadcrumb', ['container' => false, 'items' => [
                ['url' => localized_url('/'), 'label' => __('portfolio.nav.home')],
                ['label' => __('portfolio.nav.portfolio')],
            ]])

            <div class="projects-index-hero-content" data-aos="fade-up">
                <span class="section-badge">{{ __('portfolio.portfolio.badge') }}</span>
                <h1 class="projects-index-title">{{ __('portfolio.portfolio.indexTitle') }}</h1>
                <p class="projects-index-subtitle">{{ __('portfolio.portfolio.indexSubtitle') }}</p>

                <div class="projects-index-stats">
                    <div class="projects-stat glass-card">
                        <span class="projects-stat-value">{{ number_format($totalProjects) }}</span>
                        <span class="projects-stat-label">{{ __('portfolio.portfolio.totalProjects') }}</span>
                    </div>
                    <div class="projects-stat glass-card">
                        <span class="projects-stat-value">{{ number_format($categories->count()) }}</span>
                        <span class="projects-stat-label">{{ __('portfolio.portfolio.categories') }}</span>
                    </div>
                    <div class="projects-stat glass-card">
                        <span class="projects-stat-value">{{ number_format($years->count()) }}</span>
                        <span class="projects-stat-label">{{ __('portfolio.portfolio.years') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="projects-index-content section-padding">
        <div class="container">
            <div class="projects-index-toolbar glass-card" data-aos="fade-up">
                <div class="projects-toolbar-top">
                    <div class="projects-toolbar-label">
                        <i class="fas fa-sliders-h" aria-hidden="true"></i>
                        <span>{{ __('portfolio.portfolio.filterLabel') }}</span>
                    </div>

                    <form method="get" action="{{ route('projects.index') }}" class="projects-year-form">
                        @if($activeCategory)
                            <input type="hidden" name="service" value="{{ $activeCategory }}">
                        @endif
                        <label for="projectYearFilter" class="visually-hidden">{{ __('portfolio.portfolio.yearLabel') }}</label>
                        <select id="projectYearFilter" name="year" class="projects-year-select" onchange="this.form.submit()">
                            <option value="">{{ __('portfolio.portfolio.allYears') }}</option>
                            @foreach($years as $yearOption)
                                <option value="{{ $yearOption }}" @selected($activeYear == $yearOption)>{{ $yearOption }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="portfolio-filter projects-index-filter">
                    <a href="{{ route('projects.index', array_filter(['year' => $activeYear])) }}"
                       class="filter-btn {{ empty($activeCategory) ? 'active' : '' }}">
                        {{ __('portfolio.portfolio.filter.all') }}
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('projects.index', array_filter(['service' => $category->slug, 'year' => $activeYear])) }}"
                           class="filter-btn {{ $activeCategory === $category->slug ? 'active' : '' }}">
                            {{ $category->getTranslation('title', $locale) ?: $category->getTranslation('name', $locale) }}
                        </a>
                    @endforeach
                </div>

                @if($activeCategory || $activeYear)
                    <div class="projects-active-filters">
                        <span class="projects-active-label">{{ __('portfolio.portfolio.activeFilters') }}</span>
                        @if($activeCategory)
                            @php $activeCategoryModel = $categories->firstWhere('slug', $activeCategory); @endphp
                            @if($activeCategoryModel)
                                <a href="{{ route('projects.index', array_filter(['year' => $activeYear])) }}" class="projects-filter-chip">
                                    {{ $activeCategoryModel->getTranslation('title', $locale) ?: $activeCategoryModel->getTranslation('name', $locale) }}
                                    <i class="fas fa-times" aria-hidden="true"></i>
                                </a>
                            @endif
                        @endif
                        @if($activeYear)
                            <a href="{{ route('projects.index', array_filter(['category' => $activeCategory])) }}" class="projects-filter-chip">
                                {{ $activeYear }}
                                <i class="fas fa-times" aria-hidden="true"></i>
                            </a>
                        @endif
                        <a href="{{ route('projects.index') }}" class="projects-clear-filters">
                            {{ __('portfolio.portfolio.clearFilters') }}
                        </a>
                    </div>
                @endif
            </div>

            @if($projects->total() > 0)
                <p class="projects-results-meta" data-aos="fade-up">
                    {{ __('portfolio.portfolio.showing', ['from' => $from, 'to' => $to, 'total' => $projects->total()]) }}
                </p>
            @endif

            <div class="row g-4 projects-index-grid">
                @forelse($projects as $index => $project)
                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                        <x-project-index-card :project="$project" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="projects-empty-state glass-card text-center" data-aos="fade-up">
                            <div class="projects-empty-icon">
                                <i class="fas fa-folder-open" aria-hidden="true"></i>
                            </div>
                            <h2>{{ __('portfolio.portfolio.emptyTitle') }}</h2>
                            <p>{{ __('portfolio.portfolio.empty') }}</p>
                            <a href="{{ route('projects.index') }}" class="btn btn-primary btn-glow">
                                {{ __('portfolio.portfolio.clearFilters') }}
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($projects->hasPages())
                <div class="projects-pagination-wrap" data-aos="fade-up">
                    {{ $projects->links('vendor.pagination.projects') }}
                </div>
            @endif
        </div>
    </section>

    @include('partials.detail.footer', ['type' => 'project', 'activeSection' => 'portfolio', 'profileName' => $profileName ?? null])
@endsection
