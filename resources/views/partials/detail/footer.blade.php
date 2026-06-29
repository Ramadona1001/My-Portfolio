@props([
    'type' => 'project',
    'activeSection' => 'portfolio',
])

<section class="detail-cta">
    <div class="container">
        <div class="detail-cta-box glass-card" data-aos="zoom-in">
            <div class="detail-cta-content">
                @if($type === 'blog')
                    <h2>{{ __('portfolio.detail.blogCtaTitle') }}</h2>
                    <p>{{ __('portfolio.detail.blogCtaDesc') }}</p>
                @else
                    <h2>{{ __('portfolio.detail.ctaTitle') }}</h2>
                    <p>{{ __('portfolio.detail.ctaDesc') }}</p>
                @endif
            </div>
            <div class="detail-cta-action">
                <a href="{{ localized_url('/#contact') }}" class="btn btn-primary btn-lg btn-glow">{{ __('portfolio.detail.ctaBtn') }}</a>
            </div>
        </div>
    </div>
</section>

<footer class="site-footer" aria-label="Site footer">
    <div class="container">
        <div class="footer-bottom justify-content-center">
            <p>&copy; {{ date('Y') }} {{ $profileName ?? 'Alex Morgan' }}. {{ __('portfolio.footer.rights') }}</p>
        </div>
    </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>

<nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Mobile app navigation">
    <div class="mobile-bottom-nav-inner">
        <a href="{{ localized_url('/#hero') }}" class="mobile-nav-item {{ $activeSection === 'hero' ? 'active' : '' }}" data-section="hero" aria-label="Home">
            <i class="fas fa-home" aria-hidden="true"></i>
            <span>{{ __('portfolio.nav.home') }}</span>
        </a>
        <a href="{{ localized_url('/#portfolio') }}" class="mobile-nav-item {{ $activeSection === 'portfolio' ? 'active' : '' }}" data-section="portfolio" aria-label="Portfolio">
            <i class="fas fa-briefcase" aria-hidden="true"></i>
            <span>{{ __('portfolio.nav.portfolio') }}</span>
        </a>
        <a href="{{ localized_url('/#blog') }}" class="mobile-nav-item {{ $activeSection === 'blog' ? 'active' : '' }}" data-section="blog" aria-label="Blog">
            <i class="fas fa-newspaper" aria-hidden="true"></i>
            <span>{{ __('portfolio.nav.blog') }}</span>
        </a>
        <a href="{{ localized_url('/#contact') }}" class="mobile-nav-item {{ $activeSection === 'contact' ? 'active' : '' }}" data-section="contact" aria-label="Contact">
            <i class="fas fa-envelope" aria-hidden="true"></i>
            <span>{{ __('portfolio.nav.contact') }}</span>
        </a>
        <button type="button" class="mobile-nav-item" id="mobileMenuBtn" aria-label="Open menu" aria-expanded="false">
            <i class="fas fa-bars" aria-hidden="true"></i>
            <span>{{ __('portfolio.nav.menu') }}</span>
        </button>
    </div>
</nav>
