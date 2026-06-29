<?php

namespace App\Filament\Resources\DynamicComponents;

use App\Filament\Resources\Concerns\HiddenFromNavigation;

use App\Filament\Resources\DynamicComponents\Pages\CreateDynamicComponent;
use App\Filament\Resources\DynamicComponents\Pages\EditDynamicComponent;
use App\Filament\Resources\DynamicComponents\Pages\ListDynamicComponents;
use App\Filament\Resources\DynamicComponents\Schemas\DynamicComponentForm;
use App\Filament\Resources\DynamicComponents\Tables\DynamicComponentsTable;
use App\Models\DynamicComponent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DynamicComponentResource extends Resource
{
    use HiddenFromNavigation;

    protected static ?string $model = DynamicComponent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DynamicComponentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DynamicComponentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDynamicComponents::route('/'),
            'create' => CreateDynamicComponent::route('/create'),
            'edit' => EditDynamicComponent::route('/{record}/edit'),
        ];
    }
}
