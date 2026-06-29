<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\Concerns\SyncsPageSeo;
use App\Filament\Resources\Pages\PageResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreatePage extends CreateRecord
{
    use SyncsPageSeo;

    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['slug']) && ! empty($data['title']['en'])) {
            $data['slug'] = Str::slug($data['title']['en']);
        }

        unset($data['seo']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->syncPageSeo($this->record, $this->form->getState());
    }
}
