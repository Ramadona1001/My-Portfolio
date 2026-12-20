<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\PostRevision;
use App\Models\User;
use Illuminate\Support\Str;

class BlogPostService
{
    public function __construct(
        protected BlogSlugService $slugs,
        protected ContentCacheService $cache,
    ) {}

    public function recordRevision(Post $post, ?User $user): void
    {
        PostRevision::query()->create([
            'post_id' => $post->getKey(),
            'user_id' => $user?->getKey(),
            'snapshot' => $post->withoutRelations()->toArray(),
        ]);
    }

    public function duplicate(Post $post): Post
    {
        $copy = $post->replicate(['slug', 'views_count', 'published_at', 'scheduled_at']);
        $copy->status = PostStatus::Draft;
        $copy->is_published = false;
        $copy->views_count = 0;
        $copy->save();

        $titles = $post->getTranslations('title');
        foreach ($titles as $locale => $title) {
            if (is_string($title) && $title !== '') {
                $titles[$locale] = $title.' (copy)';
            }
        }
        $copy->setTranslations('title', $titles);
        $copy->save();

        $copy->tags()->sync($post->tags()->pluck('id'));
        $copy->relatedPosts()->sync(
            $post->relatedPosts()->pluck('posts.id')->mapWithKeys(fn ($id, $i) => [$id => ['sort_order' => $i + 1]])->all()
        );

        $slugMap = [];
        foreach (['en', 'ar'] as $locale) {
            $base = $this->slugs->slugForLocale($post, $locale) ?: Str::slug($copy->getTranslation('title', $locale));
            $slugMap[$locale] = $base.'-copy-'.$copy->getKey();
        }
        $this->slugs->syncPostSlugs($copy, $slugMap);

        if ($post->seo) {
            $seoCopy = $post->seo->replicate();
            $seoCopy->seoable_id = $copy->getKey();
            $seoCopy->save();
        }

        return $copy->fresh(['tags', 'category', 'seo']);
    }

    public function calculateReadingTime(Post $post, string $locale): int
    {
        $text = strip_tags(implode(' ', array_filter([
            $post->getTranslation('body', $locale, false),
            $post->getTranslation('intro', $locale, false),
            $post->getTranslation('paragraph_1', $locale, false),
            $post->getTranslation('paragraph_2', $locale, false),
            $post->getTranslation('paragraph_3', $locale, false),
            $post->getTranslation('paragraph_4', $locale, false),
        ])));

        $words = str_word_count($text);

        return max(1, (int) ceil($words / 200));
    }

    public function flushCaches(Post $post): void
    {
        foreach (['en', 'ar'] as $locale) {
            $slug = $this->slugs->slugForLocale($post, $locale);
            if ($slug) {
                $this->cache->flushPost($slug);
            }
        }
        $this->cache->flushHome();
    }
}