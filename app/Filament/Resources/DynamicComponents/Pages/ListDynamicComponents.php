<?php

namespace App\Filament\Resources\DynamicComponents\Pages;

use App\Filament\Resources\DynamicComponents\DynamicComponentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDynamicComponents extends ListRecords
{
    protected static string $resource = DynamicComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
