<?php

namespace App\Filament\Resources\HomepageSections\Tables;

use App\Support\HomepageSectionRegistry;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class HomepageSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable()
                    ->width('60px'),
                TextColumn::make('key')
                    ->label('Section')
                    ->formatStateUsing(fn (string $state): string => HomepageSectionRegistry::label($state))
                    ->description(fn ($record) => HomepageSectionRegistry::description($record->key))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Heading')
                    ->getStateUsing(fn ($record) => $record->getTranslation('title', 'en'))
                    ->limit(40)
                    ->toggleable(),
                IconColumn::make('uses_images')
                    ->label('Images')
                    ->boolean()
                    ->getStateUsing(fn ($record) => HomepageSectionRegistry::usesImagesOnSite($record->key))
                    ->trueIcon('heroicon-o-photo')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('info')
                    ->falseColor('gray')
                    ->tooltip(fn ($record) => HomepageSectionRegistry::imageStatusLabel($record)),
                TextColumn::make('image_status')
                    ->label('Media status')
                    ->getStateUsing(fn ($record) => HomepageSectionRegistry::imageStatusLabel($record))
                    ->badge()
                    ->color(fn ($record) => HomepageSectionRegistry::imageStatusColor($record)),
                ImageColumn::make('preview')
                    ->label('Preview')
                    ->getStateUsing(function ($record) {
                        $collections = array_keys(HomepageSectionRegistry::mediaCollections($record->key));

                        foreach ($collections as $name) {
                            $url = $record->getFirstMediaUrl($name, 'thumb');

                            if ($url) {
                                return $url;
                            }
                        }

                        return null;
                    })
                    ->circular()
                    ->visibleFrom('lg'),
                IconColumn::make('is_enabled')
                    ->label('Live')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                TernaryFilter::make('is_enabled')->label('Visible on site'),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('View on site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => HomepageSectionRegistry::previewUrl($record))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No homepage sections yet')
            ->emptyStateDescription('Run the seeder or create sections for each homepage block.');
    }
}
