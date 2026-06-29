<!-- Portfolio Section -->
<section id="portfolio" class="section-padding bg-section" aria-labelledby="portfolio-title">
    <div class="container">
        <x-section-header :section="$section" />
        @if(!$section?->getTranslation('title', app()->getLocale(), false))
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">{{ __('portfolio.portfolio.badge') }}</span>
                <h2 id="portfolio-title" class="section-title">{{ __('portfolio.portfolio.title') }}</h2>
                <p class="section-subtitle">{{ __('portfolio.portfolio.subtitle') }}</p>
            </div>
        @endif

        @if($projects->isNotEmpty())
            <x-portfolio-slider :projects="$projects" />
        @else
            <p class="text-center text-muted mt-5">{{ __('portfolio.portfolio.empty') }}</p>
        @endif
    </div>
</section>
