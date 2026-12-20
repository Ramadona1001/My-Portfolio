<?php

namespace App\Filament\Resources\BlogTags\Pages;

use App\Filament\Resources\BlogTags\Concerns\ManagesBlogTagRecord;
use App\Filament\Resources\BlogTags\TagResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTag extends EditRecord
{
    use ManagesBlogTagRecord;

    protected static string $resource = TagResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['slug_locales'] = [
            'en' => $this->record->slugForLocale('en'),
            'ar' => $this->record->slugForLocale('ar'),
        ];

        if (empty($data['name'])) {
            $data['name'] = $this->record->name;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}