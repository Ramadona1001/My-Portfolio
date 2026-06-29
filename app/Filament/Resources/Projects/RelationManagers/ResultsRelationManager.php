<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResultsRelationManager extends RelationManager
{
    protected static string $relationship = 'results';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('sort_order')->numeric()->default(0)->required(),
            Tabs::make('Translations')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('value.en')->label('Value')->required(),
                    TextInput::make('label.en')->label('Label')->required(),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('value.ar')->label('Value')->required(),
                    TextInput::make('label.ar')->label('Label')->required(),
                ]),
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('value')->getStateUsing(fn ($record) => $record->getTranslation('value', 'en')),
                TextColumn::make('label')->getStateUsing(fn ($record) => $record->getTranslation('label', 'en')),
                TextColumn::make('sort_order')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
