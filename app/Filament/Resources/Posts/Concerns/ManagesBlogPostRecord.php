<?php

namespace App\Filament\Resources\Posts\Concerns;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Services\BlogPostService;
use App\Services\BlogSlugService;
use Filament\Facades\Filament;

trait ManagesBlogPostRecord
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->normalizeBlogPostFormData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->normalizeBlogPostFormData($data);
    }

    protected function afterCreate(): void
    {
        $this->persistBlogPostExtras($this->getRecord(), $this->form->getState());
    }

    protected function afterSave(): void
    {
        $this->persistBlogPostExtras($this->getRecord(), $this->form->getState());
    }

    protected function normalizeBlogPostFormData(array $data): array
    {
        $status = $data['status'] ?? PostStatus::Draft->value;
        $data['is_published'] = in_array($status, [PostStatus::Published->value, PostStatus::Scheduled->value], true);

        if ($status === PostStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $data['locale_published'] = [
            'en' => (bool) data_get($data, 'locale_published.en', true),
            'ar' => (bool) data_get($data, 'locale_published.ar', true),
        ];

        $data['read_time_minutes'] = max(
            (int) ($data['read_time_minutes'] ?? 1),
            $this->estimateReadingMinutesFromForm($data, 'en'),
            $this->estimateReadingMinutesFromForm($data, 'ar'),
        );

        if (empty($data['slug']) && filled(data_get($data, 'slug_locales.en'))) {
            $data['slug'] = \Illuminate\Support\Str::slug((string) data_get($data, 'slug_locales.en'));
        }

        return $data;
    }

    protected function estimateReadingMinutesFromForm(array $data, string $locale): int
    {
        $text = strip_tags(implode(' ', array_filter([
            data_get($data, "body.{$locale}"),
            data_get($data, "intro.{$locale}"),
            data_get($data, "paragraph_1.{$locale}"),
            data_get($data, "paragraph_2.{$locale}"),
            data_get($data, "paragraph_3.{$locale}"),
            data_get($data, "paragraph_4.{$locale}"),
        ])));

        $words = str_word_count($text);

        return max(1, (int) ceil($words / 200));
    }

    protected function persistBlogPostExtras(Post $post, array $data): void
    {
        $slugs = $data['slug_locales'] ?? $data['slugs'] ?? [];
        app(BlogSlugService::class)->syncPostSlugs($post, $slugs);
        $this->syncPostSeo($post, $data);
        app(BlogPostService::class)->recordRevision($post, Filament::auth()->user());
        app(BlogPostService::class)->flushCaches($post);
    }

    protected function syncPostSeo(Post $post, array $data): void
    {
        $seoData = data_get($data, 'seo', []);

        if (! is_array($seoData)) {
            return;
        }

        $seo = $post->seo()->firstOrNew();

        foreach ([
            'meta_title',
            'meta_description',
            'meta_keywords',
            'focus_keyword',
            'secondary_keywords',
            'og_title',
            'og_description',
            'twitter_title',
            'twitter_description',
        ] as $field) {
            foreach (['en', 'ar'] as $locale) {
                $value = data_get($seoData, "{$field}.{$locale}");
                if ($value !== null && $value !== '') {
                    $seo->setTranslation($field, $locale, $value);
                }
            }
        }

        foreach (['og_image', 'twitter_image', 'canonical_url', 'robots'] as $field) {
            if (! empty($seoData[$field])) {
                $seo->{$field} = $seoData[$field];
            }
        }

        $seo->save();
    }
}