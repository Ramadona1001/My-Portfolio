<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('General')->schema([
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->alphaDash()
                    ->helperText('Public URL: /pages/{slug}'),
                Select::make('template')
                    ->options([
                        'default' => 'Default',
                        'legal' => 'Legal (minimal)',
                    ])
                    ->default('default')
                    ->required()
                    ->native(false),
                Toggle::make('is_published')
                    ->label('Published')
                    ->default(false)
                    ->inline(false),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Used for ordering in admin lists only.'),
            ])->columns(2),

            Tabs::make('Content')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('title.en')
                        ->label('Title')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?string $state, callable $set, callable $get): void {
                            if (filled($get('slug')) || blank($state)) {
                                return;
                            }

                            $set('slug', Str::slug($state));
                        }),
                    Textarea::make('content.en')
                        ->label('Content')
                        ->rows(16)
                        ->helperText('HTML is supported.'),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('title.ar')->label('Title')->required(),
                    Textarea::make('content.ar')
                        ->label('Content')
                        ->rows(16)
                        ->helperText('HTML is supported.'),
                ]),
            ]),

            Section::make('SEO')->description('Optional. Leave blank to use the page title and content excerpt.')->schema([
                Tabs::make('SEO translations')->tabs([
                    Tab::make('English')->schema([
                        TextInput::make('seo.meta_title.en')->label('Meta title'),
                        Textarea::make('seo.meta_description.en')->label('Meta description')->rows(2),
                    ]),
                    Tab::make('Arabic')->schema([
                        TextInput::make('seo.meta_title.ar')->label('Meta title'),
                        Textarea::make('seo.meta_description.ar')->label('Meta description')->rows(2),
                    ]),
                ]),
            ]),
        ]);
    }
}
