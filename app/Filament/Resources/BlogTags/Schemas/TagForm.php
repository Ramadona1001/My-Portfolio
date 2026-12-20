<?php

namespace App\Filament\Resources\BlogTags\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('General'))->schema([
                Toggle::make('is_active')
                    ->label(__('Active'))
                    ->default(true),
                Hidden::make('name')
                    ->dehydrated(),
            ]),

            Section::make(__('URL slugs'))->schema([
                TextInput::make('slug_locales.en')
                    ->label(__('blog.form.slug').' (EN)')
                    ->required()
                    ->alphaDash()
                    ->maxLength(120),
                TextInput::make('slug_locales.ar')
                    ->label(__('blog.form.slug').' (AR)')
                    ->required()
                    ->maxLength(120),
            ])->columns(2),

            Tabs::make(__('Content'))->tabs([
                Tab::make(__('English'))->schema(self::localeFields('en')),
                Tab::make(__('Arabic'))->schema(self::localeFields('ar')),
            ]),
        ]);
    }

    protected static function localeFields(string $locale): array
    {
        return [
            TextInput::make("label.{$locale}")
                ->label(__('blog.form.tag_name'))
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set, callable $get) use ($locale): void {
                    if ($locale !== 'en' || filled($get('slug_locales.en'))) {
                        return;
                    }

                    $set('slug_locales.en', \Illuminate\Support\Str::slug((string) $state));
                    if (! filled($get('name'))) {
                        $set('name', (string) $state);
                    }
                }),
            Textarea::make("description.{$locale}")
                ->label(__('blog.form.tag_description'))
                ->rows(3),
        ];
    }
}