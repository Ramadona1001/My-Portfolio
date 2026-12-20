<?php

namespace App\Filament\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class BlogDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Dashboard';

    protected static string|\UnitEnum|null $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.blog-dashboard';

    public function getViewData(): array
    {
        return [
            'total' => Post::query()->count(),
            'published' => Post::query()->where('status', PostStatus::Published)->count(),
            'drafts' => Post::query()->where('status', PostStatus::Draft)->count(),
            'scheduled' => Post::query()->where('status', PostStatus::Scheduled)->count(),
            'views' => (int) Post::query()->sum('views_count'),
            'categories' => Category::query()->blog()->count(),
            'tags' => Tag::query()->count(),
            'topPosts' => Post::query()->orderByDesc('views_count')->limit(5)->get(),
            'latestPosts' => Post::query()->orderByDesc('published_at')->limit(5)->get(),
            'postsUrl' => PostResource::getUrl('index'),
        ];
    }
}