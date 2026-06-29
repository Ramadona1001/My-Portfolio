<?php

namespace App\Http\Controllers;

use App\Repositories\HomeRepository;
use App\Services\ProfileService;
use App\Services\SeoService;
use App\Services\SettingService;
use App\Services\StructuredDataService;

abstract class Controller
{
    //
}

trait SharesSiteContext
{
    protected function siteContext(array $extra = []): array
    {
        $profileService = app(ProfileService::class);

        return array_merge([
            'profileName' => $profileService->name(),
            'brandInitials' => $profileService->brandInitials(),
            'brandHtml' => $profileService->brandHtml(),
        ], $extra);
    }
}
