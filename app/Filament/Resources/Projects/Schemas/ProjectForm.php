<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('General')->schema([
                TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                Select::make('category_id')->relationship('category', 'name')->searchable()->preload(),
                TextInput::make('year')->maxLength(10),
                TextInput::make('demo_url')->url()->maxLength(255),
                TextInput::make('github_url')->url()->maxLength(255),
                TextInput::make('sort_order')->numeric()->default(0),
                Toggle::make('is_featured')->default(false),
                Toggle::make('is_published')->default(true),
                DateTimePicker::make('published_at'),
            ])->columns(2),

            Tabs::make('Content')->tabs([
                Tab::make('English')->schema(self::translationFields('en')),
                Tab::make('Arabic')->schema(self::translationFields('ar')),
            ]),

            Section::make('Media')->schema([
                SpatieMediaLibraryFileUpload::make('card')
                    ->collection('card')
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
                SpatieMediaLibraryFileUpload::make('featured')
                    ->collection('featured')
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
                SpatieMediaLibraryFileUpload::make('gallery')
                    ->collection('gallery')
                    ->multiple()
                    ->reorderable()
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
            ])->columns(2),
        ]);
    }

    protected static function translationFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required(),
            Textarea::make("short_description.{$locale}")->label('Short description')->rows(3),
            Textarea::make("overview.{$locale}")->rows(4),
            Textarea::make("challenge.{$locale}")->rows(4),
            Textarea::make("solution.{$locale}")->rows(4),
            Textarea::make("results_summary.{$locale}")->label('Results summary')->rows(3),
            TextInput::make("feature_1.{$locale}")->label('Feature 1'),
            TextInput::make("feature_2.{$locale}")->label('Feature 2'),
            TextInput::make("feature_3.{$locale}")->label('Feature 3'),
            TextInput::make("feature_4.{$locale}")->label('Feature 4'),
            TextInput::make("client.{$locale}"),
            TextInput::make("duration.{$locale}"),
            TextInput::make("role.{$locale}"),
            TextInput::make("industry.{$locale}"),
        ];
    }
}
