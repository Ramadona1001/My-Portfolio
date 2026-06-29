<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identity')->schema([
                TextInput::make('brand_initials')->maxLength(10)->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone')->tel(),
                TextInput::make('experience_years_value')->label('Years of experience value'),
                TextInput::make('map_embed_url')->label('Map embed URL')->url()->columnSpanFull(),
            ])->columns(2),

            Tabs::make('Translations')->tabs([
                Tab::make('English')->schema(self::translationFields('en')),
                Tab::make('Arabic')->schema(self::translationFields('ar')),
            ]),

            Section::make('Media')->schema([
                SpatieMediaLibraryFileUpload::make('profile')
                    ->collection('profile')
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
                SpatieMediaLibraryFileUpload::make('about')
                    ->collection('about')
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
                SpatieMediaLibraryFileUpload::make('cv')
                    ->collection('cv')
                    ->acceptedFileTypes(['application/pdf']),
            ])->columns(3),
        ]);
    }

    protected static function translationFields(string $locale): array
    {
        return [
            TextInput::make("name.{$locale}")->label('Name')->required(),
            TextInput::make("job_title.{$locale}")->label('Job title'),
            TextInput::make("location.{$locale}")->label('Location'),
            Textarea::make("bio_short.{$locale}")->label('Short bio')->rows(2),
            Textarea::make("bio_long.{$locale}")->label('Long bio')->rows(3),
            TextInput::make("availability_badge.{$locale}")->label('Availability badge'),
            TextInput::make("hero_greeting.{$locale}")->label('Hero greeting'),
            Textarea::make("hero_description.{$locale}")->label('Hero description')->rows(3),
            TextInput::make("hero_hire_label.{$locale}")->label('Hero hire button'),
            TextInput::make("hero_cv_label.{$locale}")->label('Hero CV button'),
            TextInput::make("hero_scroll_label.{$locale}")->label('Hero scroll label'),
            TextInput::make("about_heading.{$locale}")->label('About heading'),
            Textarea::make("about_bio_1.{$locale}")->label('About paragraph 1')->rows(3),
            Textarea::make("about_bio_2.{$locale}")->label('About paragraph 2')->rows(3),
            TextInput::make("experience_years_label.{$locale}")->label('Experience years label'),
            Textarea::make("footer_description.{$locale}")->label('Footer description')->rows(2),
        ];
    }
}
