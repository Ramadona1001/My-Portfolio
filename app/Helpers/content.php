<?php

use App\Models\HomepageSection;

if (! function_exists('section_text')) {
    function section_text(?HomepageSection $section, string $field, ?string $fallbackKey = null): string
    {
        $locale = app()->getLocale();

        if ($section?->getTranslation($field, $locale, false)) {
            return $section->getTranslation($field, $locale);
        }

        return $fallbackKey ? __($fallbackKey) : '';
    }
}

if (! function_exists('profile_text')) {
    function profile_text(?\App\Models\Profile $profile, string $field, ?string $fallbackKey = null): string
    {
        $locale = app()->getLocale();

        if ($profile?->getTranslation($field, $locale, false)) {
            return $profile->getTranslation($field, $locale);
        }

        return $fallbackKey ? __($fallbackKey) : '';
    }
}

if (! function_exists('media_url')) {
    function media_url(?object $model, string $collection, ?string $fallback = null, string $conversion = ''): ?string
    {
        if ($model && method_exists($model, 'getFirstMediaUrl')) {
            $url = $model->getFirstMediaUrl($collection, $conversion ?: '');

            if ($url) {
                if (method_exists($model, 'getFirstMedia')) {
                    $media = $model->getFirstMedia($collection);

                    if ($media) {
                        $url .= (str_contains($url, '?') ? '&' : '?').'v='.$media->updated_at?->timestamp;
                    }
                }

                return $url;
            }
        }

        return $fallback ? asset($fallback) : null;
    }
}

if (! function_exists('portfolio_asset_url')) {
    function portfolio_asset_url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        }

        return asset($path);
    }
}

if (! function_exists('blog_post_url')) {
    function blog_post_url(\App\Models\Post $post, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $slug = $post->slugForLocale($locale) ?? $post->slug;

        return localized_url('/blog/'.$slug, $locale);
    }
}

if (! function_exists('blog_category_url')) {
    function blog_category_url(\App\Models\Category $category, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $slug = $category->slugForLocale($locale) ?? $category->slug;

        return localized_url('/blog/category/'.$slug, $locale);
    }
}

if (! function_exists('blog_tag_url')) {
    function blog_tag_url(\App\Models\Tag $tag, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $slug = $tag->slugForLocale($locale) ?? $tag->slug;

        return localized_url('/blog/tag/'.$slug, $locale);
    }
}

if (! function_exists('setting_value')) {
    function setting_value(string $key, mixed $default = null): mixed
    {
        return app(\App\Services\SettingService::class)->get($key, $default);
    }
}

if (! function_exists('prepare_legal_page_content')) {
    /**
     * @return array{content: string, toc: array<int, array{id: string, label: string}>, updated: ?string}
     */
    function prepare_legal_page_content(string $html): array
    {
        $updated = null;

        if (preg_match('/Last updated:<\/strong>\s*([^<]+)/i', $html, $matches)) {
            $updated = trim(html_entity_decode($matches[1]));
        } elseif (preg_match('/آخر تحديث:<\/strong>\s*([^<]+)/u', $html, $matches)) {
            $updated = trim(html_entity_decode($matches[1]));
        }

        $html = preg_replace('/<p>\s*<strong>(?:Last updated|آخر تحديث):<\/strong>[^<]*<\/p>\s*/iu', '', $html, 1) ?? $html;
        $html = preg_replace('/^\s*<h1[^>]*>.*?<\/h1>\s*/is', '', $html, 1) ?? $html;

        $toc = [];

        $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function (array $matches) use (&$toc) {
            $label = trim(html_entity_decode(strip_tags($matches[2])));
            $id = \Illuminate\Support\Str::slug($label) ?: 'section-'.(count($toc) + 1);
            $toc[] = ['id' => $id, 'label' => $label];

            return '<h2 id="'.e($id).'"'.$matches[1].'>'.$matches[2].'</h2>';
        }, $html) ?? $html;

        return [
            'content' => $content,
            'toc' => $toc,
            'updated' => $updated,
        ];
    }
}

if (! function_exists('prepare_blog_article_body')) {
    /**
     * Prepare rich HTML from the admin editor for the public article layout.
     *
     * @return array{content: string, toc: array<int, array{id: string, label: string, level: int}>}
     */
    function prepare_blog_article_body(string $html): array
    {
        $html = trim($html);

        if ($html === '') {
            return ['content' => '', 'toc' => []];
        }

        $html = preg_replace('/^\s*<h1[^>]*>.*?<\/h1>\s*/is', '', $html, 1) ?? $html;

        $toc = [];
        $index = 0;

        $content = preg_replace_callback(
            '/<h([23])([^>]*)>(.*?)<\/h\1>/is',
            function (array $matches) use (&$toc, &$index) {
                $level = (int) $matches[1];
                $label = trim(html_entity_decode(strip_tags($matches[3])));
                $index++;
                $id = \Illuminate\Support\Str::slug($label) ?: 'section-'.$index;
                $toc[] = ['id' => $id, 'label' => $label, 'level' => $level];

                return '<h'.$level.' id="'.e($id).'"'.$matches[2].'>'.$matches[3].'</h'.$level.'>';
            },
            $html
        ) ?? $html;

        return [
            'content' => $content,
            'toc' => $toc,
        ];
    }
}

if (! function_exists('post_has_legacy_body')) {
    function post_has_legacy_body(\App\Models\Post $post, string $locale): bool
    {
        foreach ([
            'heading_1', 'heading_2',
            'paragraph_1', 'paragraph_2', 'paragraph_3', 'paragraph_4',
            'list_item_1', 'list_item_2', 'list_item_3',
            'quote',
        ] as $field) {
            if ($post->getTranslation($field, $locale, false)) {
                return true;
            }
        }

        return false;
    }
}
