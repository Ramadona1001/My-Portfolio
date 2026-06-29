<!-- About Section -->
<section id="about" class="section-padding" aria-labelledby="about-title">
    <div class="container">
        <x-section-header :section="$section" />

        <div class="row align-items-center g-5 mt-4">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <img src="{{ media_url($section, 'about', null, 'webp') ?? media_url($profile, 'about', $profile?->about_image, 'webp') }}"
                         alt="{{ $profile?->getTranslation('name', app()->getLocale()) }}"
                         class="about-img" width="600" height="700" loading="lazy">
                    <div class="about-experience-badge glass-card">
                        <span class="exp-number">{{ $profile?->experience_years_value ?? '10+' }}</span>
                        <span class="exp-text">{{ profile_text($profile, 'experience_years_label', 'portfolio.about.yearsExp') }}</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="about-content">
                    <h3 class="about-heading">{{ profile_text($profile, 'about_heading', 'portfolio.about.heading') }}</h3>
                    <p>{{ profile_text($profile, 'about_bio_1', 'portfolio.about.bio1') }}</p>
                    <p>{{ profile_text($profile, 'about_bio_2', 'portfolio.about.bio2') }}</p>

                    @if($profileHighlights->isNotEmpty())
                        <ul class="about-highlights">
                            @foreach($profileHighlights as $highlight)
                                <li>
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>{{ $highlight->getTranslation('text', app()->getLocale()) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="#contact" class="btn btn-primary">{{ __('portfolio.about.cta') }}</a>
                </div>
            </div>
        </div>

        <x-stat-grid :statistics="$statistics" />
    </div>
</section>
