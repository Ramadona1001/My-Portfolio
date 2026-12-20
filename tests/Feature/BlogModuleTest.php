<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\PostSlug;
use App\Services\BlogSlugService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_blog_hides_drafts(): void
    {
        $draft = Post::query()->create([
            'slug' => 'draft-post',
            'status' => PostStatus::Draft,
            'is_published' => false,
            'title' => ['en' => 'Draft', 'ar' => 'Draft'],
            'locale_published' => ['en' => true, 'ar' => true],
        ]);

        PostSlug::query()->create(['post_id' => $draft->id, 'locale' => 'en', 'slug' => 'draft-post']);

        $this->get('/en/blog/draft-post')->assertNotFound();
    }

    public function test_slug_uniqueness_per_locale(): void
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $a = Post::query()->create([
            'slug' => 'post-a',
            'status' => PostStatus::Draft,
            'title' => ['en' => 'A', 'ar' => 'A'],
        ]);
        PostSlug::query()->create(['post_id' => $a->id, 'locale' => 'en', 'slug' => 'shared-slug']);

        app(BlogSlugService::class)->syncPostSlugs(
            Post::query()->create(['slug' => 'post-b', 'status' => PostStatus::Draft, 'title' => ['en' => 'B', 'ar' => 'B']]),
            ['en' => 'shared-slug']
        );
    }
}