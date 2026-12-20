<?php

namespace App\Services;

use App\Models\Category;
use App\Models\CategorySlug;
use App\Models\Post;
use App\Models\PostRedirect;
use App\Models\PostSlug;
use App\Models\Tag;
use App\Models\TagSlug;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogSlugService
{
    /**
     * @param  array<string, string>  $slugs
     */
    public function syncPostSlugs(Post $post, array $slugs): void
    {
        foreach (['en', 'ar'] as $locale) {
            $slug = trim($slugs[$locale] ?? '');

            if ($slug === '') {
                continue;
            }

            $slug = Str::slug($slug);

            $existing = PostSlug::query()
                ->where('locale', $locale)
                ->where('slug', $slug)
                ->where('post_id', '!=', $post->getKey())
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    "slug_locales.{$locale}" => __('validation.unique', ['attribute' => "slug ({$locale})"]),
                ]);
            }

            $current = PostSlug::query()
                ->where('post_id', $post->getKey())
                ->where('locale', $locale)
                ->first();

            if ($current && $current->slug !== $slug && $post->status?->value === 'published') {
                PostRedirect::query()->updateOrCreate(
                    ['locale' => $locale, 'from_slug' => $current->slug],
                    ['to_slug' => $slug, 'status_code' => 301],
                );
            }

            PostSlug::query()->updateOrCreate(
                ['post_id' => $post->getKey(), 'locale' => $locale],
                ['slug' => $slug],
            );
        }

        $primary = PostSlug::query()->where('post_id', $post->getKey())->where('locale', 'en')->value('slug');

        if ($primary) {
            $post->forceFill(['slug' => $primary])->saveQuietly();
        }
    }

    public function slugForLocale(Post $post, string $locale): ?string
    {
        return PostSlug::query()
            ->where('post_id', $post->getKey())
            ->where('locale', $locale)
            ->value('slug') ?? ($locale === 'en' ? $post->getAttribute('slug') : null);
    }

    /**
     * @param  array<string, string>  $slugs
     */
    public function syncCategorySlugs(Category $category, array $slugs): void
    {
        foreach (['en', 'ar'] as $locale) {
            $slug = Str::slug(trim($slugs[$locale] ?? ''));

            if ($slug === '') {
                continue;
            }

            if (CategorySlug::query()->where('locale', $locale)->where('slug', $slug)->where('category_id', '!=', $category->getKey())->exists()) {
                throw ValidationException::withMessages([
                    "slugs.{$locale}" => __('validation.unique', ['attribute' => "slug ({$locale})"]),
                ]);
            }

            CategorySlug::query()->updateOrCreate(
                ['category_id' => $category->getKey(), 'locale' => $locale],
                ['slug' => $slug],
            );
        }
    }

    public function categorySlugForLocale(Category $category, string $locale): ?string
    {
        return CategorySlug::query()
            ->where('category_id', $category->getKey())
            ->where('locale', $locale)
            ->value('slug') ?? ($locale === 'en' ? $category->slug : null);
    }

    /**
     * @param  array<string, string>  $slugs
     */
    public function syncTagSlugs(Tag $tag, array $slugs): void
    {
        foreach (['en', 'ar'] as $locale) {
            $slug = $this->normalizeTagSlug((string) ($slugs[$locale] ?? ''), $locale);

            if ($slug === '') {
                continue;
            }

            if (TagSlug::query()->where('locale', $locale)->where('slug', $slug)->where('tag_id', '!=', $tag->getKey())->exists()) {
                throw ValidationException::withMessages([
                    "slug_locales.{$locale}" => __('validation.unique', ['attribute' => "slug ({$locale})"]),
                ]);
            }

            TagSlug::query()->updateOrCreate(
                ['tag_id' => $tag->getKey(), 'locale' => $locale],
                ['slug' => $slug],
            );
        }
    }

    public function tagSlugForLocale(Tag $tag, string $locale): ?string
    {
        return TagSlug::query()
            ->where('tag_id', $tag->getKey())
            ->where('locale', $locale)
            ->value('slug') ?? ($locale === 'en' ? $tag->slug : null);
    }

    protected function normalizeTagSlug(string $value, string $locale): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        if ($locale === 'ar') {
            $value = preg_replace('/\s+/u', '-', $value) ?? $value;

            return trim($value, '-');
        }

        return Str::slug($value);
    }
}