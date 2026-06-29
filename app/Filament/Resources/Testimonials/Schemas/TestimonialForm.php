<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Author')->schema([
                TextInput::make('author_name')->required(),
                TextInput::make('rating')->numeric()->minValue(1)->maxValue(5)->default(5),
                TextInput::make('sort_order')->numeric()->default(0),
                Toggle::make('is_published')->default(true),
            ])->columns(2),

            Tabs::make('Translations')->tabs([
                Tab::make('English')->schema([
                    Textarea::make('quote.en')->label('Quote')->rows(4)->required(),
                    TextInput::make('author_role.en')->label('Author role')->required(),
                ]),
                Tab::make('Arabic')->schema([
                    Textarea::make('quote.ar')->label('Quote')->rows(4)->required(),
                    TextInput::make('author_role.ar')->label('Author role')->required(),
                ]),
            ]),

            Section::make('Media')->schema([
                SpatieMediaLibraryFileUpload::make('avatar')
                    ->collection('avatar')
                    ->image()
                    ->conversion('thumb')
                    ->responsiveImages(),
            ]),
        ]);
    }
}
