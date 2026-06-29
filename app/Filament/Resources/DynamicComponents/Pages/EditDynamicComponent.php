<?php

namespace App\Filament\Resources\DynamicComponents\Pages;

use App\Filament\Resources\DynamicComponents\DynamicComponentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDynamicComponent extends EditRecord
{
    protected static string $resource = DynamicComponentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
