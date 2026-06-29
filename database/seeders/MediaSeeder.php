<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProfileMedia();
        $this->seedSectionMedia();
        $this->seedTestimonialMedia();
        $this->seedProjectMedia();
        $this->seedPostMedia();
    }

    protected function seedProfileMedia(): void
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return;
        }

        $this->attachIfMissing($profile, 'profile', $profile->profile_image);
        $this->attachIfMissing($profile, 'about', $profile->about_image);

        if ($profile->cv_path) {
            $this->attachIfMissing($profile, 'cv', $profile->cv_path);
        }
    }

    protected function seedTestimonialMedia(): void
    {
        Testimonial::query()->each(function (Testimonial $testimonial): void {
            $this->attachIfMissing($testimonial, 'avatar', $testimonial->author_image);
        });
    }

    protected function seedProjectMedia(): void
    {
        Project::query()->each(function (Project $project): void {
            $this->attachIfMissing($project, 'card', $project->card_image);
            $this->attachIfMissing($project, 'featured', $project->featured_image);
        });
    }

    protected function seedPostMedia(): void
    {
        Post::query()->each(function (Post $post): void {
            $this->attachIfMissing($post, 'featured', $post->featured_image);

            if ($post->author_image) {
                $this->attachIfMissing($post, 'author', $post->author_image);
            }
        });
    }

    protected function seedSectionMedia(): void
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return;
        }

        $hero = HomepageSection::query()->where('key', 'hero')->first();

        if ($hero) {
            $this->attachIfMissing($hero, 'profile', $profile->profile_image);
            $this->attachIfMissing($hero, 'cv', $profile->cv_path);
        }

        $about = HomepageSection::query()->where('key', 'about')->first();

        if ($about) {
            $this->attachIfMissing($about, 'about', $profile->about_image);
        }
    }

    protected function attachIfMissing(object $model, string $collection, ?string $path): void
    {
        if (! $path || ! method_exists($model, 'getFirstMedia') || $model->getFirstMedia($collection)) {
            return;
        }

        $fullPath = public_path($path);

        if (! is_file($fullPath)) {
            return;
        }

        $model->addMedia($fullPath)->preservingOriginal()->toMediaCollection($collection);
    }
}
