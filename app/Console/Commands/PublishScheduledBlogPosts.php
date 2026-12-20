<?php

namespace App\Console\Commands;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Services\BlogPostService;
use Illuminate\Console\Command;

class PublishScheduledBlogPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';

    protected $description = 'Publish blog posts whose scheduled time has passed';

    public function handle(BlogPostService $posts): int
    {
        $due = Post::query()
            ->where('status', PostStatus::Scheduled)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get();

        foreach ($due as $post) {
            $post->update([
                'status' => PostStatus::Published,
                'is_published' => true,
                'published_at' => $post->published_at ?? now(),
            ]);
            $posts->flushCaches($post);
        }

        $this->info('Published '.$due->count().' scheduled posts.');

        return self::SUCCESS;
    }
}