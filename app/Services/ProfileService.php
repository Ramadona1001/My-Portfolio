<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Support\Facades\Cache;

class ProfileService
{
    public function current(): ?Profile
    {
        return Cache::remember('site.profile', 3600, fn () => Profile::query()->first());
    }

    public function brandInitials(): string
    {
        $configured = app(\App\Services\SiteConfigurationService::class)->brandInitials();

        if ($configured) {
            return $configured;
        }

        return $this->current()?->brand_initials ?? 'AM';
    }

    public function name(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $profile = $this->current();

        if ($profile) {
            return $profile->getTranslation('name', $locale, false)
                ?: $profile->getTranslation('name', 'en')
                ?: config('app.name');
        }

        return config('app.name');
    }

    public function brandHtml(?string $locale = null): string
    {
        $name = $this->name($locale);
        $parts = explode(' ', $name, 2);

        if (count($parts) === 2) {
            return e($parts[0]).'<span class="gradient-text">'.e($parts[1]).'</span>';
        }

        return e($name);
    }
}
