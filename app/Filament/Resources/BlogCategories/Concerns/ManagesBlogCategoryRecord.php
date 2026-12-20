<?php

namespace App\Filament\Resources\BlogCategories\Concerns;

use App\Models\Category;
use App\Services\BlogSlugService;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

trait ManagesBlogCategoryRecord
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = 'blog';

        return $this->normalizeCategoryData($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['type'] = 'blog';

        return $this->normalizeCategoryData($data);
    }

    protected function afterCreate(): void
    {
        $this->persistCategorySlugs($this->getRecord(), $this->form->getState());
    }

    protected function afterSave(): void
    {
        $this->persistCategorySlugs($this->getRecord(), $this->form->getState());
    }

    protected function normalizeCategoryData(array $data): array
    {
        if (empty($data['slug']) && ! empty($data['slugs']['en'])) {
            $data['slug'] = $data['slugs']['en'];
        }

        $data['slug'] ??= Str::slug($data['name']['en'] ?? 'category');

        return $data;
    }

    protected function persistCategorySlugs(Category $category, array $data): void
    {
        app(BlogSlugService::class)->syncCategorySlugs($category, $data['slugs'] ?? []);
    }

    protected function ensureCategoryCanBeDeleted(Category $category): bool
    {
        if ($category->posts()->exists()) {
            Notification::make()
                ->title(__('Cannot delete category with posts'))
                ->body(__('Reassign or remove posts from this category first.'))
                ->danger()
                ->send();

            return false;
        }

        if ($category->children()->exists()) {
            Notification::make()
                ->title(__('Cannot delete category with subcategories'))
                ->danger()
                ->send();

            return false;
        }

        return true;
    }
}