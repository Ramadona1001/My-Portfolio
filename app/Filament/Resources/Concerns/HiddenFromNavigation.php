<?php

namespace App\Filament\Resources\Concerns;

trait HiddenFromNavigation
{
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
