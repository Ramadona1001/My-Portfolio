<?php

namespace App\Filament\Resources\Posts\Schemas;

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

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('General')->schema([
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Select::make('category_id')->relationship('category', 'name')->searchable()->preload(),
                TextInput::make('author_name')->maxLength(255),
                TextInput::make('read_time_minutes')->numeric()->default(5),
                Toggle::make('is_published')->default(false),
                DateTimePicker::make('published_at'),
            ])->columns(2),

            Tabs::make('Content')->tabs([
                Tab::make('English')->schema(self::translationFields('en')),
                Tab::make('Arabic')->schema(self::translationFields('ar')),
            ]),

            Section::make('Media')->schema([
                SpatieMediaLibraryFileUpload::make('featured')
                    ->collection('featured')
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
                SpatieMediaLibraryFileUpload::make('author_avatar')
                    ->collection('author')
                    ->image()
                    ->conversion('thumb')
                    ->responsiveImages(),
            ])->columns(2),
        ]);
    }

    protected static function translationFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->required(),
            Textarea::make("excerpt.{$locale}")->rows(2),
            Textarea::make("intro.{$locale}")->rows(3),
            TextInput::make("read_time_label.{$locale}")->label('Read time label'),
            TextInput::make("heading_1.{$locale}"),
            TextInput::make("heading_2.{$locale}"),
            Textarea::make("paragraph_1.{$locale}")->rows(3),
            Textarea::make("paragraph_2.{$locale}")->rows(3),
            Textarea::make("paragraph_3.{$locale}")->rows(3),
            Textarea::make("paragraph_4.{$locale}")->rows(3),
            TextInput::make("list_item_1.{$locale}"),
            TextInput::make("list_item_2.{$locale}"),
            TextInput::make("list_item_3.{$locale}"),
            Textarea::make("quote.{$locale}")->rows(2),
        ];
    }
}
