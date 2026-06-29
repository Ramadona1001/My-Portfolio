<?php

namespace App\Services;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Model;

class SeoService
{
    public function forModel(?Model $model, array $defaults = []): array
    {
        if (! $model || ! method_exists($model, 'seo')) {
            return $this->mergeDefaults([], $defaults);
        }

        $seo = $model->seo;

        if (! $seo instanceof SeoMeta) {
            return $this->mergeDefaults([], $defaults);
        }

        $locale = app()->getLocale();

        return $this->mergeDefaults([
            'title' => $seo->getTranslation('meta_title', $locale) ?: ($defaults['title'] ?? config('app.name')),
            'description' => $seo->getTranslation('meta_description', $locale) ?: ($defaults['description'] ?? ''),
            'keywords' => $seo->getTranslation('meta_keywords', $locale) ?: ($defaults['keywords'] ?? ''),
            'og_title' => $seo->getTranslation('og_title', $locale) ?: ($defaults['og_title'] ?? $defaults['title'] ?? ''),
            'og_description' => $seo->getTranslation('og_description', $locale) ?: ($defaults['og_description'] ?? $defaults['description'] ?? ''),
            'og_image' => $seo->og_image ?: ($defaults['og_image'] ?? ''),
            'twitter_title' => $seo->getTranslation('twitter_title', $locale) ?: ($defaults['twitter_title'] ?? $defaults['title'] ?? ''),
            'twitter_description' => $seo->getTranslation('twitter_description', $locale) ?: ($defaults['twitter_description'] ?? $defaults['description'] ?? ''),
            'twitter_image' => $seo->twitter_image ?: ($defaults['twitter_image'] ?? $seo->og_image ?? ''),
            'canonical' => $seo->canonical_url ?: ($defaults['canonical'] ?? url()->current()),
            'robots' => $seo->robots ?: ($defaults['robots'] ?? 'index, follow'),
            'structured_data' => $seo->structured_data ?: ($defaults['structured_data'] ?? null),
        ], $defaults);
    }

    protected function mergeDefaults(array $seo, array $defaults): array
    {
        return array_merge([
            'title' => config('app.name'),
            'description' => '',
            'keywords' => '',
            'og_title' => config('app.name'),
            'og_description' => '',
            'og_image' => asset('assets/images/og-image.jpg'),
            'twitter_title' => config('app.name'),
            'twitter_description' => '',
            'twitter_image' => asset('assets/images/og-image.jpg'),
            'canonical' => url()->current(),
            'robots' => 'index, follow',
            'structured_data' => null,
        ], $defaults, array_filter($seo, fn ($value) => $value !== null && $value !== ''));
    }
}
