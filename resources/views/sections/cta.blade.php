<!-- CTA Section -->
<section id="cta" class="detail-cta section-padding-sm">
    <div class="container">
        <div class="detail-cta-box glass-card" data-aos="zoom-in">
            <div class="detail-cta-content">
                <h2>{{ section_text($section, 'title', 'portfolio.detail.ctaTitle') }}</h2>
                <p>{{ section_text($section, 'subtitle', 'portfolio.detail.ctaDesc') }}</p>
            </div>
            <div class="detail-cta-action">
                <a href="{{ localized_url('/#contact') }}" class="btn btn-primary btn-lg btn-glow">
                    {{ data_get($section?->settings, 'button_label.'.app()->getLocale()) ?: __('portfolio.detail.ctaBtn') }}
                </a>
            </div>
        </div>
    </div>
</section>
