<?php

namespace App\Filament\Resources\Pages\Concerns;

use App\Models\Page;
use App\Models\SeoMeta;

trait SyncsPageSeo
{
    protected function syncPageSeo(Page $page, array $data): void
    {
        $seoData = data_get($data, 'seo', []);

        if (! is_array($seoData) || empty(array_filter(collect($seoData)->flatten()->filter()->all()))) {
            return;
        }

        /** @var SeoMeta $seo */
        $seo = $page->seo()->firstOrNew();

        foreach (['meta_title', 'meta_description'] as $field) {
            foreach (['en', 'ar'] as $locale) {
                $value = data_get($seoData, "{$field}.{$locale}");

                if ($value !== null && $value !== '') {
                    $seo->setTranslation($field, $locale, $value);
                }
            }
        }

        $seo->save();
    }

    protected function seoFormDefaults(Page $page): array
    {
        $seo = $page->seo;

        if (! $seo instanceof SeoMeta) {
            return [
                'seo' => [
                    'meta_title' => ['en' => '', 'ar' => ''],
                    'meta_description' => ['en' => '', 'ar' => ''],
                ],
            ];
        }

        return [
            'seo' => [
                'meta_title' => [
                    'en' => $seo->getTranslation('meta_title', 'en', false) ?? '',
                    'ar' => $seo->getTranslation('meta_title', 'ar', false) ?? '',
                ],
                'meta_description' => [
                    'en' => $seo->getTranslation('meta_description', 'en', false) ?? '',
                    'ar' => $seo->getTranslation('meta_description', 'ar', false) ?? '',
                ],
            ],
        ];
    }
}
