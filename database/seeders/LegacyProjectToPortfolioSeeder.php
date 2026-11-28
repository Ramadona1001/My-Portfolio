<?php

namespace Database\Seeders;

use App\Models\PortfolioProject;
use App\Models\Project;
use Illuminate\Database\Seeder;

class LegacyProjectToPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->each(fn (Project $project) => $this->syncProject($project));
    }

    protected function syncProject(Project $project): void
    {
        $cover = $project->featured_image ?: $project->card_image;

        $record = PortfolioProject::query()->updateOrCreate(
            ['slug' => $project->slug],
            [
                'title' => $project->getTranslations('title'),
                'client_name' => $project->getTranslation('client', 'en') ?: null,
                'summary' => $project->getTranslations('short_description') ?: $project->getTranslations('overview'),
                'challenge' => $project->getTranslations('challenge'),
                'solution' => $project->getTranslations('solution'),
                'outcome' => $project->getTranslations('results_summary'),
                'cover_image' => $cover,
                'project_url' => $project->demo_url,
                'completed_on' => $project->year
                    ? $project->year.'-06-01'
                    : optional($project->published_at)?->toDateString(),
                'is_featured' => (bool) $project->is_featured,
                'is_published' => (bool) $project->is_published,
                'display_order' => (int) ($project->sort_order ?? 0),
            ],
        );

        if ($project->relationLoaded('seo') === false) {
            $project->load('seo');
        }

        $seo = $project->seo;

        if ($seo) {
            $record->fill([
                'meta_title' => $seo->getTranslations('meta_title'),
                'meta_description' => $seo->getTranslations('meta_description'),
                'keywords' => $seo->getTranslations('meta_keywords'),
                'canonical_url' => $seo->canonical_url,
                'robots' => $seo->robots,
                'og_image' => $seo->og_image,
            ])->saveQuietly();
        }
    }
}