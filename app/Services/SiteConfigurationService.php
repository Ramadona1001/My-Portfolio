<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\SiteConfiguration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SiteConfigurationService
{
    public function __construct(
        protected SettingService $settings,
        protected ContentCacheService $cache,
    ) {}

    public function current(): SiteConfiguration
    {
        return SiteConfiguration::current();
    }

    public function defaultSeo(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $config = $this->current();

        $title = $config->getTranslation('meta_title', $locale, false)
            ?: __('portfolio.meta.title', [], $locale);

        $description = $config->getTranslation('meta_description', $locale, false)
            ?: __('portfolio.meta.description', [], $locale);

        $keywords = $config->getTranslation('meta_keywords', $locale, false)
            ?: __('portfolio.meta.keywords', [], $locale);

        $ogImage = media_url($config, 'og_image') ?: asset('assets/images/og-image.jpg');

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'og_title' => $config->getTranslation('og_title', $locale, false) ?: $title,
            'og_description' => $config->getTranslation('og_description', $locale, false) ?: $description,
            'og_image' => $ogImage,
            'twitter_title' => $config->getTranslation('twitter_title', $locale, false) ?: $title,
            'twitter_description' => $config->getTranslation('twitter_description', $locale, false) ?: $description,
            'twitter_image' => $ogImage,
            'robots' => $config->robots ?: 'index, follow',
        ];
    }

    public function faviconUrl(): string
    {
        return media_url($this->current(), 'favicon') ?: asset('assets/images/favicon.svg');
    }

    public function logoUrl(): ?string
    {
        return media_url($this->current(), 'logo', null, 'webp');
    }

    public function brandInitials(): ?string
    {
        return $this->current()->brand_initials;
    }

    public function useLogo(): bool
    {
        return (bool) $this->current()->use_logo && $this->logoUrl();
    }

    public function footerLogoUrl(): ?string
    {
        return media_url($this->current(), 'footer_logo', null, 'webp');
    }

    public function useFooterLogo(): bool
    {
        return (bool) $this->current()->use_footer_logo && $this->footerLogoUrl();
    }

    public function loaderEnabled(): bool
    {
        return (bool) $this->current()->loader_enabled;
    }

    public function loaderText(string $field, string $fallbackKey): string
    {
        $locale = app()->getLocale();
        $config = $this->current();

        return $config->getTranslation($field, $locale, false)
            ?: __($fallbackKey, [], $locale);
    }

    public function navHireLabel(): string
    {
        $locale = app()->getLocale();
        $config = $this->current();

        return $config->getTranslation('nav_hire_label', $locale, false)
            ?: __('portfolio.nav.hire', [], $locale);
    }

    public function footerText(string $field, string $fallbackKey): string
    {
        $locale = app()->getLocale();
        $config = $this->current();

        return $config->getTranslation($field, $locale, false)
            ?: __($fallbackKey, [], $locale);
    }

    public function footerDescription(?string $locale = null, ?\App\Models\Profile $profile = null): string
    {
        $locale ??= app()->getLocale();
        $config = $this->current();

        $configured = $config->getTranslation('footer_description', $locale, false);
        if ($configured) {
            return $configured;
        }

        if ($profile) {
            $profileText = $profile->getTranslation('footer_description', $locale, false);
            if ($profileText) {
                return $profileText;
            }
        }

        return __('portfolio.footer.desc', [], $locale);
    }

    public function footerShowNewsletter(): bool
    {
        return (bool) ($this->current()->footer_show_newsletter ?? true);
    }

    public function footerShowServices(): bool
    {
        return (bool) ($this->current()->footer_show_services ?? true);
    }

    public function footerPrivacyUrl(): ?string
    {
        return $this->footerPageUrl($this->current()->footer_privacy_url);
    }

    public function footerTermsUrl(): ?string
    {
        return $this->footerPageUrl($this->current()->footer_terms_url);
    }

    public function footerPageUrl(?string $storedSlug): ?string
    {
        $slug = self::normalizeFooterPageSlug($storedSlug);

        return $slug ? '/pages/'.$slug : null;
    }

    public static function normalizeFooterPageSlug(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $value = trim($value);

        if (preg_match('~/pages/([^/?#]+)~', $value, $matches)) {
            return $matches[1];
        }

        $value = ltrim($value, '/');

        if (str_starts_with($value, 'pages/')) {
            $value = substr($value, 6);
        }

        return $value ?: null;
    }

    public function formData(): array
    {
        $config = $this->current();
        $data = $config->toArray();

        foreach ($config->translatable as $field) {
            $data[$field] = [
                'en' => $config->getTranslation($field, 'en', false) ?? '',
                'ar' => $config->getTranslation($field, 'ar', false) ?? '',
            ];
        }

        $data['theme_primary'] = $this->settings->get('theme.primary', '#6366f1');
        $data['theme_secondary'] = $this->settings->get('theme.secondary', '#ec4899');
        $data['analytics_google'] = $this->settings->get('analytics.google');
        $data['menu_items'] = app(MenuService::class)->formItems(MenuService::LOCATION_MAIN);
        $data['footer_menu_items'] = app(MenuService::class)->formItems(MenuService::LOCATION_FOOTER);
        $data['footer_privacy_url'] = self::normalizeFooterPageSlug($config->footer_privacy_url);
        $data['footer_terms_url'] = self::normalizeFooterPageSlug($config->footer_terms_url);

        return $data;
    }

    public function save(array $data): void
    {
        $config = SiteConfiguration::query()->firstOrCreate([]);

        $config->fill(collect($data)->only([
            'robots',
            'loader_enabled',
            'brand_initials',
            'use_logo',
            'footer_show_newsletter',
            'footer_show_services',
            'use_footer_logo',
        ])->toArray());

        $config->footer_privacy_url = self::normalizeFooterPageSlug($data['footer_privacy_url'] ?? null);
        $config->footer_terms_url = self::normalizeFooterPageSlug($data['footer_terms_url'] ?? null);

        foreach ($config->translatable as $field) {
            foreach (['en', 'ar'] as $locale) {
                $value = data_get($data, "{$field}.{$locale}");

                if ($value !== null) {
                    $config->setTranslation($field, $locale, $value);
                }
            }
        }

        $config->save();

        $this->settings->set('theme.primary', $data['theme_primary'] ?? '#6366f1', 'theme', 'text');
        $this->settings->set('theme.secondary', $data['theme_secondary'] ?? '#ec4899', 'theme', 'text');
        $this->settings->set('analytics.google', $data['analytics_google'] ?? null, 'analytics', 'text');

        app(MenuService::class)->syncItems($data['menu_items'] ?? [], MenuService::LOCATION_MAIN);
        app(MenuService::class)->syncItems($data['footer_menu_items'] ?? [], MenuService::LOCATION_FOOTER);

        SiteConfiguration::flushCache();
        MenuService::flushCache();
        Cache::forget('site.settings');
        $this->cache->flushHome();
    }
}
