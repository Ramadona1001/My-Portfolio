<?php

namespace App\Filament\Resources\BlogTags\Pages;

use App\Filament\Resources\BlogTags\Concerns\ManagesBlogTagRecord;
use App\Filament\Resources\BlogTags\TagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    use ManagesBlogTagRecord;

    protected static string $resource = TagResource::class;
}