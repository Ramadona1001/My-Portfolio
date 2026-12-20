<?php

namespace App\Filament\Resources\BlogTags\Concerns;

use App\Models\Tag;
use App\Services\BlogSlugService;
use Illuminate\Support\Str;

trait ManagesBlogTagRecord
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->normalizeTagFormData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->normalizeTagFormData($data);
    }

    protected function afterCreate(): void
    {
        $this->persistTagSlugs($this->getRecord(), $this->form->getState());
    }

    protected function afterSave(): void
    {
        $this->persistTagSlugs($this->getRecord(), $this->form->getState());
    }

    protected function normalizeTagFormData(array $data): array
    {
        $labelEn = data_get($data, 'label.en');

        $data['name'] = filled($data['name'] ?? null)
            ? $data['name']
            : (filled($labelEn) ? $labelEn : 'tag');

        $slugEn = data_get($data, 'slug_locales.en') ?: data_get($data, 'slugs.en');

        if (filled($slugEn)) {
            $data['slug'] = Str::slug($slugEn);
        } elseif (filled($labelEn)) {
            $data['slug'] = Str::slug($labelEn);
        }

        return $data;
    }

    protected function persistTagSlugs(Tag $tag, array $data): void
    {
        $slugs = $data['slug_locales'] ?? $data['slugs'] ?? [];

        app(BlogSlugService::class)->syncTagSlugs($tag, $slugs);
    }
}