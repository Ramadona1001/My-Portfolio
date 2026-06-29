<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    public const LOCATION_MAIN = 'main';

    public const LOCATION_FOOTER = 'footer';

    public function menu(string $location = self::LOCATION_MAIN): Menu
    {
        $name = match ($location) {
            self::LOCATION_FOOTER => 'Footer Quick Links',
            default => 'Main Navigation',
        };

        return Menu::query()->firstOrCreate(
            ['location' => $location],
            ['name' => $name, 'is_active' => true]
        );
    }

    public function items(string $location = self::LOCATION_MAIN): Collection
    {
        return Cache::remember("site.menu.{$location}", 3600, function () use ($location) {
            $menu = Menu::query()
                ->where('location', $location)
                ->where('is_active', true)
                ->first();

            if (! $menu) {
                return collect();
            }

            return MenuItem::query()
                ->where('menu_id', $menu->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function main(): Collection
    {
        return $this->items(self::LOCATION_MAIN);
    }

    public function footer(): Collection
    {
        return $this->items(self::LOCATION_FOOTER);
    }

    public function formItems(string $location = self::LOCATION_MAIN): array
    {
        return $this->menu($location)->items()->get()->map(function (MenuItem $item) {
            return [
                'id' => $item->id,
                'label' => [
                    'en' => $item->getTranslation('label', 'en', false) ?? '',
                    'ar' => $item->getTranslation('label', 'ar', false) ?? '',
                ],
                'url' => $item->url,
                'icon' => $item->icon,
                'is_active' => $item->is_active,
            ];
        })->values()->all();
    }

    public function syncItems(array $items, string $location = self::LOCATION_MAIN): void
    {
        $menu = $this->menu($location);
        $keptIds = [];

        foreach (array_values($items) as $index => $item) {
            $payload = [
                'menu_id' => $menu->id,
                'label' => [
                    'en' => $item['label']['en'] ?? '',
                    'ar' => $item['label']['ar'] ?? '',
                ],
                'url' => $item['url'] ?? '#hero',
                'icon' => $item['icon'] ?? null,
                'sort_order' => $index + 1,
                'is_active' => (bool) ($item['is_active'] ?? true),
            ];

            if (! empty($item['id'])) {
                $record = MenuItem::query()->where('menu_id', $menu->id)->find($item['id']);
                if ($record) {
                    $record->update($payload);
                    $keptIds[] = $record->id;

                    continue;
                }
            }

            $created = MenuItem::query()->create($payload);
            $keptIds[] = $created->id;
        }

        MenuItem::query()
            ->where('menu_id', $menu->id)
            ->whereNotIn('id', $keptIds)
            ->delete();

        Cache::forget("site.menu.{$location}");
    }

    public static function flushCache(): void
    {
        Cache::forget('site.menu.'.self::LOCATION_MAIN);
        Cache::forget('site.menu.'.self::LOCATION_FOOTER);
    }
}
