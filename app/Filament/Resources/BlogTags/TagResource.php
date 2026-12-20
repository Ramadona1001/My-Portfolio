<?php

namespace App\Filament\Resources\BlogTags;

use App\Filament\Resources\BlogTags\Pages\CreateTag;
use App\Filament\Resources\BlogTags\Pages\EditTag;
use App\Filament\Resources\BlogTags\Pages\ListTags;
use App\Filament\Resources\BlogTags\Schemas\TagForm;
use App\Models\Tag;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    protected static ?string $navigationLabel = 'Tags';

    protected static ?string $modelLabel = 'Tag';

    protected static ?string $pluralModelLabel = 'Tags';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHashtag;

    protected static string|\UnitEnum|null $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('blog.tags.plural');
    }

    public static function getModelLabel(): string
    {
        return __('blog.tags.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('blog.tags.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return TagForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')
                ->label(__('blog.form.tag_name'))
                ->getStateUsing(fn (Tag $record) => $record->displayName('en')),
            TextColumn::make('slug_en')
                ->label(__('blog.form.slug').' (EN)')
                ->getStateUsing(fn (Tag $record) => $record->slugForLocale('en')),
            TextColumn::make('posts_count')->counts('posts')->label(__('Posts')),
            IconColumn::make('is_active')->boolean()->label(__('Active')),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTags::route('/'),
            'create' => CreateTag::route('/create'),
            'edit' => EditTag::route('/{record}/edit'),
        ];
    }
}