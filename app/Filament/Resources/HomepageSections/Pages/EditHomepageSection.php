<?php

namespace App\Filament\Resources\HomepageSections\Pages;

use App\Filament\Resources\HomepageSections\HomepageSectionResource;
use App\Support\HomepageSectionRegistry;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHomepageSection extends EditRecord
{
    protected static string $resource = HomepageSectionResource::class;

    public function getTitle(): string
    {
        return 'Edit '.HomepageSectionRegistry::label($this->record->key);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_on_site')
                ->label('View on site')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => HomepageSectionRegistry::previewUrl($this->record))
                ->openUrlInNewTab(),
            DeleteAction::make()->hidden(),
        ];
    }
}
