<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\SiteConfiguration;
use Illuminate\Database\Seeder;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = require __DIR__.'/data/legal-pages.php';
        $footerUpdates = [];

        foreach ($pages as $pageData) {
            $page = Page::withTrashed()->updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'content' => $pageData['content'],
                    'template' => $pageData['template'],
                    'is_published' => true,
                    'sort_order' => $pageData['sort_order'],
                    'deleted_at' => null,
                ]
            );

            if ($page->trashed()) {
                $page->restore();
            }

            $seo = $page->seo()->firstOrNew();

            foreach (['meta_title', 'meta_description'] as $field) {
                foreach (['en', 'ar'] as $locale) {
                    $seo->setTranslation($field, $locale, $pageData['seo'][$field][$locale]);
                }
            }

            $seo->robots = 'index, follow';
            $seo->save();

            if (! empty($pageData['footer_setting']) && ! empty($pageData['footer_slug'])) {
                $footerUpdates[$pageData['footer_setting']] = $pageData['footer_slug'];
            }
        }

        if ($footerUpdates !== []) {
            $config = SiteConfiguration::query()->firstOrCreate([]);
            $config->fill($footerUpdates);
            $config->save();
        }

        cache()->forget('pages.published');
        SiteConfiguration::flushCache();
    }
}
