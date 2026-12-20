<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->nullable();
            $table->string('profile_image')->nullable();
            $table->json('bio')->nullable();
            $table->json('social_links')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('post_slugs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('slug');
            $table->timestamps();
            $table->unique(['locale', 'slug']);
            $table->unique(['post_id', 'locale']);
        });

        Schema::create('post_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->json('snapshot');
            $table->timestamps();
            $table->index(['post_id', 'created_at']);
        });

        Schema::create('post_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 8);
            $table->string('from_slug');
            $table->string('to_slug');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->timestamps();
            $table->unique(['locale', 'from_slug']);
        });

        Schema::create('category_slugs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('slug');
            $table->timestamps();
            $table->unique(['locale', 'slug']);
            $table->unique(['category_id', 'locale']);
        });

        Schema::create('tag_slugs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 8);
            $table->string('slug');
            $table->timestamps();
            $table->unique(['locale', 'slug']);
            $table->unique(['tag_id', 'locale']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
            $table->string('image')->nullable()->after('name');
            $table->json('description')->nullable()->after('image');
            $table->boolean('is_active')->default(true)->after('sort_order');
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->json('featured_image_alt')->nullable()->after('image');
        });

        if (Schema::hasTable('tags') && ! Schema::hasColumn('tags', 'label')) {
            Schema::table('tags', function (Blueprint $table) {
                $table->json('label')->nullable()->after('name');
                $table->json('description')->nullable()->after('label');
                $table->boolean('is_active')->default(true)->after('description');
            });

            foreach (DB::table('tags')->get() as $tag) {
                DB::table('tags')->where('id', $tag->id)->update([
                    'label' => json_encode(['en' => $tag->name, 'ar' => $tag->name], JSON_UNESCAPED_UNICODE),
                ]);

                if (! empty($tag->slug)) {
                    DB::table('tag_slugs')->insert([
                        ['tag_id' => $tag->id, 'locale' => 'en', 'slug' => $tag->slug, 'created_at' => now(), 'updated_at' => now()],
                        ['tag_id' => $tag->id, 'locale' => 'ar', 'slug' => $tag->slug.'-'.$tag->id, 'created_at' => now(), 'updated_at' => now()],
                    ]);
                }
            }
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->string('status', 20)->default('draft')->after('slug');
            $table->boolean('is_featured')->default(false)->after('status');
            $table->boolean('is_pinned')->default(false)->after('is_featured');
            $table->unsignedBigInteger('views_count')->default(0)->after('is_pinned');
            $table->timestamp('scheduled_at')->nullable()->after('published_at');
            $table->json('locale_published')->nullable()->after('scheduled_at');
            $table->json('focus_keyword')->nullable()->after('body');
            $table->json('featured_image_alt')->nullable()->after('featured_image');
            $table->foreignId('blog_author_id')->nullable()->after('author_id')->constrained('blog_authors')->nullOnDelete();
        });

        foreach (DB::table('posts')->get() as $post) {
            $status = $post->is_published ? 'published' : 'draft';

            DB::table('posts')->where('id', $post->id)->update([
                'status' => $status,
                'locale_published' => json_encode(['en' => (bool) $post->is_published, 'ar' => (bool) $post->is_published]),
            ]);

            foreach (['en', 'ar'] as $locale) {
                DB::table('post_slugs')->insert([
                    'post_id' => $post->id,
                    'locale' => $locale,
                    'slug' => $locale === 'ar' && $post->slug ? $post->slug.'-ar' : $post->slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach (DB::table('categories')->get() as $category) {
            foreach (['en', 'ar'] as $locale) {
                DB::table('category_slugs')->insert([
                    'category_id' => $category->id,
                    'locale' => $locale,
                    'slug' => $locale === 'ar' ? $category->slug.'-ar' : $category->slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Schema::table('seo_meta', function (Blueprint $table) {
            if (! Schema::hasColumn('seo_meta', 'focus_keyword')) {
                $table->json('focus_keyword')->nullable()->after('meta_keywords');
                $table->json('secondary_keywords')->nullable()->after('focus_keyword');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seo_meta', function (Blueprint $table) {
            if (Schema::hasColumn('seo_meta', 'focus_keyword')) {
                $table->dropColumn(['focus_keyword', 'secondary_keywords']);
            }
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('blog_author_id');
            $table->dropColumn([
                'status',
                'is_featured',
                'is_pinned',
                'views_count',
                'scheduled_at',
                'locale_published',
                'focus_keyword',
                'featured_image_alt',
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['image', 'description', 'is_active', 'is_featured', 'featured_image_alt']);
        });

        Schema::dropIfExists('tag_slugs');
        Schema::dropIfExists('category_slugs');
        Schema::dropIfExists('post_redirects');
        Schema::dropIfExists('post_revisions');
        Schema::dropIfExists('post_slugs');
        Schema::dropIfExists('blog_authors');
    }
};