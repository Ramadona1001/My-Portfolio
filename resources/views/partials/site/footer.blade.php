<footer class="site-footer" aria-label="Site footer">
    @php
        $footerSettings = $siteSettings ?? app(\App\Services\SiteConfigurationService::class);
        $footerLinks = $footerMenuItems ?? app(\App\Services\MenuService::class)->footer();
    @endphp
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="footer-brand" href="{{ localized_url('/#hero') }}" aria-label="{{ $profileName ?? config('app.name') }} Home">
                    @if($footerSettings->useFooterLogo())
                        <img src="{{ $footerSettings->footerLogoUrl() }}" alt="{{ $profileName ?? config('app.name') }}" class="footer-logo-img" height="44">
                    @else
                        <span class="brand-icon">{{ $brandInitials ?? 'AM' }}</span>
                        <span>{!! $brandHtml ?? e($profileName) !!}</span>
                    @endif
                </a>
                <p class="footer-desc">{{ $footerSettings->footerDescription(null, $profile ?? null) }}</p>

                @if($footerSettings->footerShowNewsletter())
                    <form id="newsletterForm" class="newsletter-form" aria-label="Newsletter subscription">
                        <label for="newsletterEmail" class="visually-hidden">{{ __('portfolio.footer.newsletter.label') }}</label>
                        <div class="input-group">
                            <input type="email" class="form-control" id="newsletterEmail" name="email" required placeholder="{{ __('portfolio.footer.newsletter.placeholder') }}">
                            <button class="btn btn-primary" type="submit" aria-label="Subscribe to newsletter"><i class="fas fa-paper-plane"></i></button>
                        </div>
                        <div id="newsletterFeedback" class="form-feedback" role="alert" aria-live="polite"></div>
                    </form>
                @endif
            </div>

            <div class="col-6 col-lg-2">
                <h3 class="footer-heading">{{ $footerSettings->footerText('footer_quick_links_heading', 'portfolio.footer.quickLinks') }}</h3>
                <ul class="footer-links">
                    @forelse($footerLinks as $item)
                        <li>
                            <a href="{{ menu_url($item->url) }}">{{ $item->getTranslation('label', app()->getLocale()) }}</a>
                        </li>
                    @empty
                        @foreach(['about', 'services', 'portfolio', 'blog', 'contact'] as $link)
                            <li><a href="{{ localized_url('/#'.$link) }}">{{ __('portfolio.nav.'.$link) }}</a></li>
                        @endforeach
                    @endforelse
                </ul>
            </div>

            @if($footerSettings->footerShowServices())
                <div class="col-6 col-lg-2">
                    <h3 class="footer-heading">{{ $footerSettings->footerText('footer_services_heading', 'portfolio.footer.services') }}</h3>
                    <ul class="footer-links">
                        @foreach(($services ?? collect())->take(5) as $service)
                            <li><a href="{{ localized_url('/#services') }}">{{ $service->getTranslation('title', app()->getLocale()) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="col-lg-4">
                <h3 class="footer-heading">{{ $footerSettings->footerText('footer_contact_heading', 'portfolio.footer.contactInfo') }}</h3>
                <ul class="footer-contact">
                    @if($profile?->email)
                        <li><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></li>
                    @endif
                    @if($profile?->phone)
                        <li><i class="fas fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/\D+/', '', $profile->phone) }}">{{ $profile->phone }}</a></li>
                    @endif
                    @if($profile?->getTranslation('location', app()->getLocale()))
                        <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>{{ $profile->getTranslation('location', app()->getLocale()) }}</span></li>
                    @endif
                </ul>
                @if(($footerSocialLinks ?? collect())->isNotEmpty())
                    <x-social-links :links="$footerSocialLinks" context="footer" />
                @endif
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $profileName ?? config('app.name') }}. {{ $footerSettings->footerText('footer_rights', 'portfolio.footer.rights') }}</p>
            <div class="footer-legal">
                @if($privacyUrl = $footerSettings->footerPrivacyUrl())
                    <a href="{{ menu_url($privacyUrl) }}">{{ __('portfolio.footer.privacy') }}</a>
                @else
                    <a href="#">{{ __('portfolio.footer.privacy') }}</a>
                @endif
                @if($termsUrl = $footerSettings->footerTermsUrl())
                    <a href="{{ menu_url($termsUrl) }}">{{ __('portfolio.footer.terms') }}</a>
                @else
                    <a href="#">{{ __('portfolio.footer.terms') }}</a>
                @endif
            </div>
        </div>
    </div>
</footer>
