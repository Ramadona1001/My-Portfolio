<?php

namespace App\Filament\Resources\BlogCategories\Pages;

use App\Filament\Resources\BlogCategories\BlogCategoryResource;
use App\Filament\Resources\BlogCategories\Concerns\ManagesBlogCategoryRecord;
use Filament\Resources\Pages\CreateRecord;

class CreateBlogCategory extends CreateRecord
{
    use ManagesBlogCategoryRecord;

    protected static string $resource = BlogCategoryResource::class;
}