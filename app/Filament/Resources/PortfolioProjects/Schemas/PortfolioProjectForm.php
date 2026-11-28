<?php

namespace App\Filament\Resources\PortfolioProjects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PortfolioProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('General')->schema([
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(120)
                    ->alphaDash(),
                TextInput::make('client_name')->maxLength(255),
                TextInput::make('project_url')->label('Live URL')->url()->maxLength(255),
                DatePicker::make('completed_on'),
                TextInput::make('display_order')->numeric()->default(0),
                Toggle::make('is_featured')->default(false),
                Toggle::make('is_published')->default(true),
                Select::make('services')
                    ->relationship('services', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('title', 'en'))
                    ->multiple()
                    ->searchable()
                    ->preload(),
            ])->columns(2),

            Tabs::make('Content')->tabs([
                Tab::make('English')->schema(self::translationFields('en')),
                Tab::make('Arabic')->schema(self::translationFields('ar')),
            ]),

            Section::make('Cover image')->schema([
                FileUpload::make('cover_image')
                    ->disk('public')
                    ->directory('portfolio/covers')
                    ->image()
                    ->maxSize(5120),
            ]),

            Section::make('SEO')->schema([
                Tabs::make('SeoTabs')->tabs([
                    Tab::make('English')->schema(self::seoFields('en')),
                    Tab::make('Arabic')->schema(self::seoFields('ar')),
                ]),
                TextInput::make('canonical_url')->url()->maxLength(255),
                TextInput::make('robots')->maxLength(32)->placeholder('index, follow'),
                TextInput::make('og_image')->label('OG image URL')->maxLength(255),
                TextInput::make('schema_type')->maxLength(40)->placeholder('CreativeWork'),
            ]),
        ]);
    }

    protected static function translationFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required($locale === 'en'),
            Textarea::make("summary.{$locale}")->label('Summary')->rows(3),
            Textarea::make("challenge.{$locale}")->rows(4),
            Textarea::make("solution.{$locale}")->rows(4),
            Textarea::make("outcome.{$locale}")->label('Outcome / results')->rows(4),
        ];
    }

    protected static function seoFields(string $locale): array
    {
        return [
            TextInput::make("meta_title.{$locale}")->label('Meta title'),
            Textarea::make("meta_description.{$locale}")->label('Meta description')->rows(3),
            TextInput::make("keywords.{$locale}")->label('Keywords'),
        ];
    }
}