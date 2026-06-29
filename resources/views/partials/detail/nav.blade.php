@props([
    'activeNav' => null,
])

<div id="scroll-progress" class="scroll-progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Page scroll progress"></div>

<header>
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top glass-nav scrolled" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand brand-logo" href="{{ localized_url('/') }}" aria-label="{{ $profileName ?? config('app.name') }} Home">
                <x-brand-mark :site-settings="$siteSettings ?? null" :profile-name="$profileName ?? null" :brand-initials="$brandInitials ?? 'AM'" :brand-html="$brandHtml ?? null" />
            </a>

            <div class="lang-switcher navbar-toggler d-lg-none" role="group" aria-label="Language selector">
                <button class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" data-lang="en" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">EN</button>
                <button class="lang-btn {{ app()->getLocale() === 'ar' ? 'active' : '' }}" data-lang="ar" aria-pressed="{{ app()->getLocale() === 'ar' ? 'true' : 'false' }}">AR</button>
            </div>

            <div class="collapse navbar-collapse mobile-side-nav" id="navbarNav">
                <div class="mobile-side-nav-header d-lg-none">
                    <div class="mobile-side-nav-brand">
                        <span class="brand-icon">{{ $brandInitials ?? 'AM' }}</span>
                        <span>{{ __('portfolio.nav.menu') }}</span>
                    </div>
                    <button type="button" class="mobile-side-nav-close" id="mobileSideNavClose" aria-label="Close menu">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>
                <ul class="navbar-nav mx-auto">
                    @include('partials.site.menu-items', ['mainMenuItems' => $mainMenuItems ?? collect()])
                </ul>
                <div class="nav-actions d-flex align-items-center gap-3">
                    <div class="lang-switcher d-none d-lg-flex" role="group" aria-label="Language selector">
                        <button class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" data-lang="en" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">EN</button>
                        <button class="lang-btn {{ app()->getLocale() === 'ar' ? 'active' : '' }}" data-lang="ar" aria-pressed="{{ app()->getLocale() === 'ar' ? 'true' : 'false' }}">AR</button>
                    </div>
                    <a href="{{ localized_url('/#contact') }}" class="btn btn-primary btn-sm nav-cta">{{ ($siteSettings ?? null)?->navHireLabel() ?? __('portfolio.nav.hire') }}</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<div class="mobile-nav-overlay" id="mobileNavOverlay" aria-hidden="true"></div>
