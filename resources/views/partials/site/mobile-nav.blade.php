<!-- Mobile Bottom Navigation -->
  <nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Mobile app navigation">
    <div class="mobile-bottom-nav-inner">
      <a href="#hero" class="mobile-nav-item active" data-section="hero" data-i18n-aria="nav.home" aria-label="Home">
        <i class="fas fa-home" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.home') }}</span>
      </a>
      <a href="#portfolio" class="mobile-nav-item" data-section="portfolio" aria-label="Portfolio">
        <i class="fas fa-briefcase" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.portfolio') }}</span>
      </a>
      <a href="#blog" class="mobile-nav-item" data-section="blog" aria-label="Blog">
        <i class="fas fa-newspaper" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.blog') }}</span>
      </a>
      <a href="#contact" class="mobile-nav-item" data-section="contact" aria-label="Contact">
        <i class="fas fa-envelope" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.contact') }}</span>
      </a>
      <button type="button" class="mobile-nav-item" id="mobileMenuBtn" aria-label="Open menu" aria-expanded="false">
        <i class="fas fa-bars" aria-hidden="true"></i>
        <span >{{ __('portfolio.nav.menu') }}</span>
      </button>
    </div>
  </nav>