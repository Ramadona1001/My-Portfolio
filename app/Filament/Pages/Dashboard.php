<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\PortfolioStatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            PortfolioStatsOverview::class,
        ];
    }
}
