<?php

namespace App\Filament\Resources\BlogCategories\Pages;

use App\Filament\Resources\BlogCategories\BlogCategoryResource;
use App\Filament\Resources\BlogCategories\Concerns\ManagesBlogCategoryRecord;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditBlogCategory extends EditRecord
{
    use ManagesBlogCategoryRecord;

    protected static string $resource = BlogCategoryResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['slugs'] = [
            'en' => $this->record->slugForLocale('en') ?? $this->record->slug,
            'ar' => $this->record->slugForLocale('ar') ?? $this->record->slug,
        ];

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(fn () => $this->ensureCategoryCanBeDeleted($this->record) ?: $this->halt()),
            ForceDeleteAction::make()
                ->before(fn () => $this->ensureCategoryCanBeDeleted($this->record) ?: $this->halt()),
            RestoreAction::make(),
        ];
    }
}