<?php

namespace App\Filament\Resources\Statistics\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StatisticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Counter')->schema([
                TextInput::make('value')->required(),
                TextInput::make('suffix')->placeholder('+'),
                TextInput::make('icon')->placeholder('fas fa-briefcase'),
                TextInput::make('sort_order')->numeric()->default(0)->required(),
            ])->columns(2),

            Tabs::make('Translations')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('label.en')->label('Label')->required(),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('label.ar')->label('Label')->required(),
                ]),
            ]),
        ]);
    }
}
