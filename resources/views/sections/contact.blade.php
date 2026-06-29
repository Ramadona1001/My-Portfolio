<!-- Contact Section -->
<section id="contact" class="section-padding" aria-labelledby="contact-title">
    <div class="container">
        <x-section-header :section="$section" />

        <div class="row g-5 mt-4">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="contact-info">
                    @if($profile?->email)
                        <div class="contact-item glass-card">
                            <div class="contact-icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                            <div>
                                <h3>{{ __('portfolio.contact.email') }}</h3>
                                <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                            </div>
                        </div>
                    @endif
                    @if($profile?->phone)
                        <div class="contact-item glass-card">
                            <div class="contact-icon"><i class="fas fa-phone" aria-hidden="true"></i></div>
                            <div>
                                <h3>{{ __('portfolio.contact.phone') }}</h3>
                                <a href="tel:{{ preg_replace('/\D+/', '', $profile->phone) }}">{{ $profile->phone }}</a>
                            </div>
                        </div>
                    @endif
                    @if($profile?->getTranslation('location', app()->getLocale()))
                        <div class="contact-item glass-card">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>
                            <div>
                                <h3>{{ __('portfolio.contact.location') }}</h3>
                                <p>{{ $profile->getTranslation('location', app()->getLocale()) }}</p>
                            </div>
                        </div>
                    @endif

                    @if($contactSocialLinks->isNotEmpty())
                        <div class="contact-social">
                            <h3>{{ __('portfolio.contact.follow') }}</h3>
                            <x-social-links :links="$contactSocialLinks" context="contact" />
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <x-contact-form />
            </div>
        </div>
    </div>
</section>
