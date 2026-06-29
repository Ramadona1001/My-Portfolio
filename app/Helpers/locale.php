<?php

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

if (! function_exists('localized_url')) {
    function localized_url(?string $path = null, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if ($path === null || $path === '/') {
            return LaravelLocalization::getLocalizedURL($locale, '/');
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return LaravelLocalization::getLocalizedURL($locale, $path);
    }
}

if (! function_exists('is_rtl')) {
    function is_rtl(?string $locale = null): bool
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar';
    }
}

if (! function_exists('menu_url')) {
    function menu_url(?string $url): string
    {
        if (! $url) {
            return localized_url('/#hero');
        }

        if (str_starts_with($url, '#')) {
            return localized_url('/'.$url);
        }

        return localized_url($url);
    }
}
