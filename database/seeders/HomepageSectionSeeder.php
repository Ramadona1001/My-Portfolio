<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            ['key' => 'hero', 'sort_order' => 1],
            ['key' => 'about', 'sort_order' => 2],
            ['key' => 'services', 'sort_order' => 3],
            ['key' => 'skills', 'sort_order' => 4],
            ['key' => 'portfolio', 'sort_order' => 5],
            ['key' => 'testimonials', 'sort_order' => 6],
            ['key' => 'experience', 'sort_order' => 7],
            ['key' => 'pricing', 'sort_order' => 8],
            ['key' => 'blog', 'sort_order' => 9],
            ['key' => 'contact', 'sort_order' => 10],
            ['key' => 'cta', 'sort_order' => 11],
        ];

        foreach ($sections as $section) {
            $key = $section['key'];

            HomepageSection::updateOrCreate(['key' => $key], [
                'badge' => [
                    'en' => __("portfolio.{$key}.badge", [], 'en'),
                    'ar' => __("portfolio.{$key}.badge", [], 'ar'),
                ],
                'title' => [
                    'en' => $key === 'cta' ? __('portfolio.detail.ctaTitle', [], 'en') : __("portfolio.{$key}.title", [], 'en'),
                    'ar' => $key === 'cta' ? __('portfolio.detail.ctaTitle', [], 'ar') : __("portfolio.{$key}.title", [], 'ar'),
                ],
                'subtitle' => [
                    'en' => $key === 'cta' ? __('portfolio.detail.ctaDesc', [], 'en') : __("portfolio.{$key}.subtitle", [], 'en'),
                    'ar' => $key === 'cta' ? __('portfolio.detail.ctaDesc', [], 'ar') : __("portfolio.{$key}.subtitle", [], 'ar'),
                ],
                'is_enabled' => $key !== 'pricing',
                'sort_order' => $section['sort_order'],
                'settings' => $key === 'cta' ? [
                    'button_label' => [
                        'en' => __('portfolio.detail.ctaBtn', [], 'en'),
                        'ar' => __('portfolio.detail.ctaBtn', [], 'ar'),
                    ],
                ] : [],
            ]);
        }
    }
}
