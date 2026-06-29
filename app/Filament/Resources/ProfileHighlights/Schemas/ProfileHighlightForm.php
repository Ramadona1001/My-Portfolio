<?php

namespace App\Filament\Resources\ProfileHighlights\Schemas;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfileHighlightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('sort_order')->numeric()->default(0)->required(),

            Tabs::make('Translations')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('text.en')->label('Text')->required(),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('text.ar')->label('Text')->required(),
                ]),
            ]),
        ]);
    }
}
