<?php

namespace App\Filament\Resources\BlogCategories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BlogCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('blog.form.category_name'))
                    ->getStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale()))
                    ->searchable(query: fn ($query, $search) => $query
                        ->where('name->en', 'like', "%{$search}%")
                        ->orWhere('name->ar', 'like', "%{$search}%")),
                TextColumn::make('slug_en')
                    ->label(__('blog.form.slug').' EN')
                    ->getStateUsing(fn ($record) => $record->slugForLocale('en')),
                TextColumn::make('parent.name')
                    ->label(__('Parent'))
                    ->getStateUsing(fn ($record) => $record->parent?->getTranslation('name', 'en')),
                TextColumn::make('posts_count')
                    ->label(__('Posts'))
                    ->counts('posts'),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_active')->boolean()->label(__('Active')),
                IconColumn::make('is_featured')->boolean()->label(__('Featured')),
            ])
            ->defaultSort('sort_order')
            ->filters([
                TrashedFilter::make(),
                TernaryFilter::make('is_active')->label(__('Active')),
                TernaryFilter::make('is_featured')->label(__('Featured')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}