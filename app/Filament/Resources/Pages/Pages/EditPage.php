<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\Concerns\SyncsPageSeo;
use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    use SyncsPageSeo;

    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return array_merge($data, $this->seoFormDefaults($this->getRecord()));
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['seo']);

        return $data;
    }

    protected function afterSave(): void
    {
        $this->syncPageSeo($this->record, $this->form->getState());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('View page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn (Page $record): string => localized_url(route('pages.show', $record, false)))
                ->openUrlInNewTab()
                ->visible(fn (Page $record): bool => (bool) $record->is_published),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
