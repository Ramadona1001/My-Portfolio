<!-- Services Section -->
<section id="services" class="section-padding bg-section" aria-labelledby="services-title">
    <div class="container">
        <x-section-header :section="$section" />
        @if(!$section?->getTranslation('title', app()->getLocale(), false))
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">{{ __('portfolio.services.badge') }}</span>
                <h2 id="services-title" class="section-title">{{ __('portfolio.services.title') }}</h2>
                <p class="section-subtitle">{{ __('portfolio.services.subtitle') }}</p>
            </div>
        @endif

        <div class="row g-4 mt-4">
            @foreach($services as $index => $service)
                @php $locale = app()->getLocale(); @endphp
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <article class="service-card glass-card h-100">
                        <div class="service-icon"><i class="{{ $service->icon }}" aria-hidden="true"></i></div>
                        <h3>{{ $service->getTranslation('title', $locale) }}</h3>
                        <p>{{ $service->getTranslation('description', $locale) }}</p>
                        @if($service->features->isNotEmpty())
                            <ul class="service-features">
                                @foreach($service->features as $feature)
                                    <li><i class="fas fa-check" aria-hidden="true"></i>{{ $feature->getTranslation('text', $locale) }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ localized_url('/#contact') }}" class="service-link">{{ __('portfolio.services.learnMore') }} <i class="fas fa-arrow-right"></i></a>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
