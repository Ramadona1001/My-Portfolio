<?php

namespace App\Filament\Resources\PortfolioProjects\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('path')
                ->disk('public')
                ->directory('portfolio/gallery')
                ->image()
                ->required(),
            TextInput::make('display_order')->numeric()->default(0),
            Tabs::make('Alt text')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('alt.en')->label('Alt (EN)'),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('alt.ar')->label('Alt (AR)'),
                ]),
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('path')
                    ->disk('public')
                    ->square(),
                TextColumn::make('display_order')->sortable(),
                TextColumn::make('alt')
                    ->getStateUsing(fn ($record) => $record->getTranslation('alt', app()->getLocale())),
            ])
            ->defaultSort('display_order')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}