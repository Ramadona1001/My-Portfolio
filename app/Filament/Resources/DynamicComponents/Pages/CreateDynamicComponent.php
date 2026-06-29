<?php

namespace App\Filament\Resources\DynamicComponents\Pages;

use App\Filament\Resources\DynamicComponents\DynamicComponentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDynamicComponent extends CreateRecord
{
    protected static string $resource = DynamicComponentResource::class;
}
