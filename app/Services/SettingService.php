<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function get(string $key, mixed $default = null): mixed
    {
        $value = data_get($this->all(), $key, $default);

        if (is_array($value)) {
            if (array_key_exists('default', $value) && count($value) === 1) {
                return $value['default'];
            }

            if (isset($value['en']) || isset($value['ar'])) {
                $locale = app()->getLocale();

                return $value[$locale] ?? $value['en'] ?? $default;
            }
        }

        return $value ?? $default;
    }

    public function all(): array
    {
        return Cache::remember('site.settings', 3600, function () {
            return Setting::query()
                ->get()
                ->mapWithKeys(fn (Setting $setting) => [$setting->key => $setting->value])
                ->toArray();
        });
    }

    public function set(string $key, mixed $value, string $group = 'general', string $type = 'text'): Setting
    {
        if (! is_array($value)) {
            $value = ['default' => $value];
        }

        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type]
        );

        Cache::forget('site.settings');
        app(ContentCacheService::class)->flushHome();

        return $setting;
    }
}
