@props(['plans'])

<div class="row g-4 mt-4 justify-content-center">
    @foreach($plans as $index => $plan)
        @php $locale = app()->getLocale(); @endphp
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
            <article class="pricing-card glass-card h-100 {{ $plan->is_popular ? 'popular' : '' }}">
                @if($plan->is_popular)
                    <div class="popular-badge">{{ __('portfolio.pricing.popular') }}</div>
                @endif
                <div class="pricing-header">
                    <h3>{{ $plan->getTranslation('title', $locale) }}</h3>
                    <p class="pricing-desc">{{ $plan->getTranslation('description', $locale) }}</p>
                </div>
                <div class="pricing-price">
                    <span class="currency">{{ $plan->currency === 'USD' ? '$' : $plan->currency }}</span>
                    <span class="amount">{{ number_format($plan->price, 0) }}</span>
                    <span class="period">{{ $plan->getTranslation('period_label', $locale) }}</span>
                </div>
                <ul class="pricing-features">
                    @foreach($plan->features as $feature)
                        <li class="{{ $feature->is_included ? '' : 'disabled' }}">
                            <i class="fas fa-{{ $feature->is_included ? 'check' : 'times' }}" aria-hidden="true"></i>
                            <span>{{ $feature->getTranslation('text', $locale) }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ localized_url('/#contact') }}" class="btn {{ $plan->is_popular ? 'btn-primary btn-glow' : 'btn-outline-light' }} w-100">
                    {{ __('portfolio.pricing.getStarted') }}
                </a>
            </article>
        </div>
    @endforeach
</div>
