<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\PortfolioProjects\PortfolioProjectResource;
use App\Models\ContactMessage;
use App\Models\PortfolioProject;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $unread = ContactMessage::query()->whereNull('read_at')->count();

        return [
            Stat::make('Projects', PortfolioProject::query()->published()->count())
                ->description('Published on site')
                ->url(PortfolioProjectResource::getUrl('index')),
            Stat::make('Unread messages', $unread)
                ->description($unread === 1 ? '1 needs a reply' : ($unread > 0 ? "{$unread} need a reply" : 'Inbox clear'))
                ->color($unread > 0 ? 'warning' : 'success')
                ->url(ContactMessageResource::getUrl('index')),
            Stat::make('Blog posts', Post::query()->where('is_published', true)->count())
                ->description('Published articles')
                ->color('info')
                ->url(PostResource::getUrl('index')),
        ];
    }
}
