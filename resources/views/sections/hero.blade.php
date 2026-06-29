<!-- Hero Section -->
<section id="hero" class="hero-section" aria-labelledby="hero-title">
    <canvas id="particles-canvas" aria-hidden="true"></canvas>
    <div class="hero-gradient-orb hero-orb-1" aria-hidden="true"></div>
    <div class="hero-gradient-orb hero-orb-2" aria-hidden="true"></div>

    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6 order-lg-1 order-2" data-aos="fade-right" data-aos-duration="1000">
                <div class="hero-content">
                    <span class="hero-badge glass-card">{{ section_text($section, 'badge') ?: profile_text($profile, 'availability_badge', 'portfolio.hero.badge') }}</span>
                    <h1 id="hero-title" class="hero-title">
                        <span>{{ section_text($section, 'title') ?: profile_text($profile, 'hero_greeting', 'portfolio.hero.greeting') }}</span>
                        <span class="gradient-text">{{ $profile?->getTranslation('name', app()->getLocale()) }}</span>
                    </h1>
                    <h2 class="hero-subtitle">
                        <span id="typing-text" aria-live="polite" data-phrases='@json($heroTypingPhrases->map(fn ($p) => $p->getTranslation("phrase", app()->getLocale()))->values())'></span>
                        <span class="typing-cursor" aria-hidden="true">|</span>
                    </h2>
                    <p class="hero-description">{{ section_text($section, 'subtitle') ?: profile_text($profile, 'hero_description', 'portfolio.hero.description') }}</p>
                    <div class="hero-cta">
                        <a href="#contact" class="btn btn-primary btn-lg btn-glow">
                            <i class="fas fa-rocket me-2" aria-hidden="true"></i>{{ profile_text($profile, 'hero_hire_label', 'portfolio.hero.hireBtn') }}
                        </a>
                        @if($cvUrl = media_url($section, 'cv') ?? media_url($profile, 'cv', $profile?->cv_path))
                            <a href="{{ $cvUrl }}" class="btn btn-outline-light btn-lg" download>
                                <i class="fas fa-download me-2" aria-hidden="true"></i>{{ profile_text($profile, 'hero_cv_label', 'portfolio.hero.cvBtn') }}
                            </a>
                        @endif
                    </div>
                    @if($heroSocialLinks->isNotEmpty())
                        <x-social-links :links="$heroSocialLinks" context="hero" />
                    @endif
                </div>
            </div>

            <div class="col-lg-6 order-lg-2 order-1" data-aos="fade-left" data-aos-duration="1000">
                <div class="hero-image-wrapper">
                    <div class="hero-image-ring" aria-hidden="true"></div>
                    <div class="hero-image-glow" aria-hidden="true"></div>
                    <img src="{{ media_url($section, 'profile', null, 'webp') ?? media_url($profile, 'profile', $profile?->profile_image, 'webp') }}"
                         alt="{{ $profile?->getTranslation('name', app()->getLocale()) }}"
                         class="hero-profile-img" width="500" height="500" loading="eager">
                    @foreach($heroStats as $index => $stat)
                        <div class="floating-badge badge-{{ $index + 1 }} glass-card">
                            @if($stat->icon)
                                <i class="{{ $stat->icon }} gradient-text" aria-hidden="true"></i>
                            @endif
                            <span>{{ $stat->value }} {{ $stat->getTranslation('label', app()->getLocale()) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <a href="#about" class="scroll-indicator" aria-label="Scroll to about section">
        <span class="scroll-mouse" aria-hidden="true"></span>
        <span>{{ profile_text($profile, 'hero_scroll_label', 'portfolio.hero.scroll') }}</span>
    </a>
</section>
