<?php

namespace App\Filament\Resources\HeroTypingPhrases\Pages;

use App\Filament\Resources\HeroTypingPhrases\HeroTypingPhraseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHeroTypingPhrases extends ListRecords
{
    protected static string $resource = HeroTypingPhraseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
