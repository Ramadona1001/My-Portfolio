<?php

namespace App\Filament\Resources\BlogTags\Pages;

use App\Filament\Resources\BlogTags\TagResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTag extends EditRecord
{
    protected static string $resource = TagResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['slugs'] = [
            'en' => $this->record->slugForLocale('en'),
            'ar' => $this->record->slugForLocale('ar'),
        ];

        return $data;
    }

    protected function afterSave(): void
    {
        TagResource::syncSlugs($this->record, $this->form->getState());
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}