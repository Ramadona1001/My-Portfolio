<?php

namespace App\Filament\Resources\HeroTypingPhrases\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HeroTypingPhraseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('sort_order')->numeric()->default(0)->required(),

            Tabs::make('Translations')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('phrase.en')->label('Phrase')->required(),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('phrase.ar')->label('Phrase')->required(),
                ]),
            ]),
        ]);
    }
}
