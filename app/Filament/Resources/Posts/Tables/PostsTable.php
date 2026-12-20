<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Enums\PostStatus;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->getStateUsing(fn ($record) => $record->getTranslation('title', app()->getLocale()))
                    ->searchable(query: function ($query, string $search) {
                        $query->where('title->en', 'like', "%{$search}%")
                            ->orWhere('title->ar', 'like', "%{$search}%");
                    }),
                TextColumn::make('slugs.en')->label('Slug EN')->getStateUsing(fn ($record) => $record->slugForLocale('en')),
                TextColumn::make('status')->badge(),
                TextColumn::make('category.name')->label('Category')->getStateUsing(fn ($record) => $record->category?->getTranslation('name', 'en')),
                TextColumn::make('views_count')->sortable(),
                IconColumn::make('locale_en')->label('EN')->boolean()->getStateUsing(fn ($record) => $record->isLocalePublished('en')),
                IconColumn::make('locale_ar')->label('AR')->boolean()->getStateUsing(fn ($record) => $record->isLocalePublished('ar')),
                IconColumn::make('is_featured')->boolean(),
                TextColumn::make('published_at')->dateTime()->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status')->options(PostStatus::options()),
                SelectFilter::make('category_id')->relationship('category', 'slug'),
                TernaryFilter::make('is_featured'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->action(fn (Collection $records) => $records->each->update(['status' => PostStatus::Published, 'is_published' => true])),
                    BulkAction::make('archive')
                        ->action(fn (Collection $records) => $records->each->update(['status' => PostStatus::Archived, 'is_published' => false])),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}