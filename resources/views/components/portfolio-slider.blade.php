@props(['projects'])

<div class="portfolio-slider-wrapper mt-4" data-aos="fade-up">
    <div class="portfolio-slider" id="portfolioSlider" aria-roledescription="carousel" aria-label="{{ __('portfolio.portfolio.title') }}">
        <div class="portfolio-track" id="portfolioTrack">
            @foreach($projects as $project)
                <div class="portfolio-slide">
                    <x-portfolio-card :project="$project" />
                </div>
            @endforeach
        </div>
    </div>

    @if($projects->count() > 1)
        <div class="portfolio-slider-controls">
            <button class="portfolio-slider-btn prev" id="portfolioPrev" type="button" aria-label="{{ __('portfolio.portfolio.prev') }}">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="portfolio-dots" id="portfolioDots" role="tablist" aria-label="{{ __('portfolio.portfolio.title') }}"></div>
            <button class="portfolio-slider-btn next" id="portfolioNext" type="button" aria-label="{{ __('portfolio.portfolio.next') }}">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    @endif

    <div class="portfolio-see-more text-center mt-5">
        <a href="{{ route('projects.index') }}" class="btn btn-primary btn-glow">
            {{ __('portfolio.portfolio.seeMore') }}
            <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
        </a>
    </div>
</div>
