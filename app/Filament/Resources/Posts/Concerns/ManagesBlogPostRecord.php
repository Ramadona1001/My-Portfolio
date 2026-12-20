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

        foreach (['en', 'ar'] as $locale) {
            $minutes = app(BlogPostService::class)->calculateReadingTime(
                new Post($data),
                $locale
            );
            $data['read_time_minutes'] = max($data['read_time_minutes'] ?? 1, $minutes);
        }

        return $data;
    }

    protected function persistBlogPostExtras(Post $post, array $data): void
    {
        app(BlogSlugService::class)->syncPostSlugs($post, $data['slugs'] ?? []);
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