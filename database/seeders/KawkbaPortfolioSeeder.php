<?php

namespace Database\Seeders;

use App\Models\PortfolioImage;
use App\Models\PortfolioProject;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class KawkbaPortfolioSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->projects() as $data) {
            PortfolioProject::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data['attributes'],
            );

            $project = PortfolioProject::query()->where('slug', $data['slug'])->firstOrFail();

            $this->copyPublicFile($project->cover_image);

            $serviceIds = Service::query()
                ->whereIn('slug', $data['service_slugs'])
                ->pluck('id')
                ->all();

            if ($serviceIds !== []) {
                $project->services()->sync($serviceIds);
            }

            foreach ($data['images'] as $image) {
                PortfolioImage::query()->updateOrCreate(
                    [
                        'portfolio_project_id' => $project->getKey(),
                        'path' => $image['path'],
                    ],
                    [
                        'alt' => $image['alt'],
                        'display_order' => $image['display_order'],
                    ],
                );

                $this->copyPublicFile($image['path']);
            }
        }
    }

    private function copyPublicFile(?string $relativePath): void
    {
        if ($relativePath === null || $relativePath === '' || str_contains($relativePath, '..')) {
            return;
        }

        $source = database_path('seeders/portfolio-media/'.$relativePath);

        if (! is_file($source)) {
            return;
        }

        $destination = storage_path('app/public/'.$relativePath);
        File::ensureDirectoryExists(dirname($destination));
        File::copy($source, $destination);
    }

    /**
     * @return list<array{slug: string, attributes: array<string, mixed>, service_slugs: list<string>, images: list<array{path: string, alt: array<string, string>, display_order: int}>}>
     */
    private function projects(): array
    {
        return [
            [
                'slug' => 'northline-site',
                'attributes' => [
                    'title' => ['ar' => 'موقع نورثلاين', 'en' => 'Northline site'],
                    'client_name' => 'Northline',
                    'summary' => ['ar' => 'موقع إلكتروني ثنائي اللغة لشركة خدمات، يُدار محتواه من لوحة واحدة.', 'en' => 'A bilingual website for a services company, with content managed from one admin.'],
                    'challenge' => ['ar' => 'تعريف الشركة كان موزعاً بين عروض وملفات، ولم يكن هناك مرجع واحد للعملاء.', 'en' => 'The company story was split across decks and files, with no single reference for clients.'],
                    'solution' => ['ar' => 'بنينا هيكلاً واضحاً للصفحات، ومحتوى بالعربية والإنجليزية يمكن للفريق تحديثه.', 'en' => 'We built a clear page structure and Arabic and English content the team can update.'],
                    'outcome' => ['ar' => 'أصبح الموقع المرجع الذي تُرسل إليه الاستفسارات وتعريف الخدمات.', 'en' => 'The site became the reference used for enquiries and for explaining the services.'],
                    'cover_image' => null,
                    'project_url' => null,
                    'is_featured' => true,
                    'is_published' => true,
                    'display_order' => 1,
                    'completed_on' => '2026-06-01',
                ],
                'service_slugs' => ['marketing-website'],
                'images' => [],
            ],
            [
                'slug' => 'unpublished-project',
                'attributes' => [
                    'title' => ['ar' => 'مشروع غير منشور', 'en' => 'Unpublished project'],
                    'client_name' => null,
                    'summary' => ['ar' => 'لا يظهر في الموقع.', 'en' => 'Hidden from the public site.'],
                    'challenge' => ['ar' => 'تجريبي', 'en' => 'Sample'],
                    'solution' => ['ar' => 'تجريبي', 'en' => 'Sample'],
                    'outcome' => ['ar' => 'تجريبي', 'en' => 'Sample'],
                    'cover_image' => null,
                    'project_url' => null,
                    'is_featured' => false,
                    'is_published' => false,
                    'display_order' => 9,
                    'completed_on' => null,
                ],
                'service_slugs' => [],
                'images' => [],
            ],
        ];
    }
}
