<?php

namespace App\Filament\Resources\HeroTypingPhrases\Pages;

use App\Filament\Resources\HeroTypingPhrases\HeroTypingPhraseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHeroTypingPhrase extends EditRecord
{
    protected static string $resource = HeroTypingPhraseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
