<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Link')->schema([
                TextInput::make('platform')->required(),
                TextInput::make('url')->url()->required(),
                TextInput::make('icon_class')->label('Icon class')->placeholder('fab fa-github')->required(),
                TextInput::make('sort_order')->numeric()->default(0)->required(),
            ])->columns(2),

            Section::make('Visibility')->schema([
                Toggle::make('show_in_hero')->default(true),
                Toggle::make('show_in_contact')->default(true),
                Toggle::make('show_in_footer')->default(true),
            ])->columns(3),
        ]);
    }
}
