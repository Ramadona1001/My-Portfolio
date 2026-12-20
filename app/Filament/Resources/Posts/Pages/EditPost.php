<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\Concerns\ManagesBlogPostRecord;
use App\Filament\Resources\Posts\PostResource;
use App\Services\BlogPostService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    use ManagesBlogPostRecord;

    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();
        $data['slug_locales'] = [
            'en' => $record->slugForLocale('en') ?? $record->slug,
            'ar' => $record->slugForLocale('ar') ?? $record->slug,
        ];
        $data['locale_published'] = $record->locale_published ?? ['en' => true, 'ar' => true];

        $seo = $record->seo;
        if ($seo) {
            foreach (['meta_title', 'meta_description', 'meta_keywords', 'focus_keyword', 'secondary_keywords', 'og_title', 'og_description'] as $field) {
                foreach (['en', 'ar'] as $locale) {
                    $data['seo'][$field][$locale] = $seo->getTranslation($field, $locale, false) ?? '';
                }
            }
            $data['seo']['canonical_url'] = $seo->canonical_url;
            $data['seo']['robots'] = $seo->robots;
            $data['seo']['og_image'] = $seo->og_image;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('duplicate')
                ->label('Duplicate')
                ->action(fn () => $this->redirect(PostResource::getUrl('edit', ['record' => app(BlogPostService::class)->duplicate($this->record)]))),
            Action::make('preview')
                ->label('Preview')
                ->url(fn () => blog_post_url($this->record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
