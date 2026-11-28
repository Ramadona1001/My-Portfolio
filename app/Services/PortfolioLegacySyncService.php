<?php

namespace App\Services;

use App\Models\PortfolioProject;
use App\Models\Project;
use Database\Seeders\LegacyProjectToPortfolioSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PortfolioLegacySyncService
{
    public function syncIfEmpty(): void
    {
        if (! Schema::hasTable('portfolio_projects')) {
            return;
        }

        if (PortfolioProject::query()->published()->exists()) {
            return;
        }

        if (! Project::query()->where('is_published', true)->exists()) {
            return;
        }

        if (Cache::get('portfolio.legacy-sync.attempted')) {
            return;
        }

        (new LegacyProjectToPortfolioSeeder)->run();

        Cache::put('portfolio.legacy-sync.attempted', true, now()->addDay());

        app(ContentCacheService::class)->flushHome();
    }
}