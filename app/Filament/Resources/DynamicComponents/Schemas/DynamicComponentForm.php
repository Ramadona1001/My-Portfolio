<?php

namespace App\Filament\Resources\DynamicComponents\Schemas;

use Filament\Schemas\Schema;

class DynamicComponentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }
}
