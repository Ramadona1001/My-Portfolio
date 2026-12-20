<?php

namespace App\Filament\Resources\BlogTags;

use App\Filament\Resources\BlogTags\Pages\CreateTag;
use App\Filament\Resources\BlogTags\Pages\EditTag;
use App\Filament\Resources\BlogTags\Pages\ListTags;
use App\Models\Tag;
use App\Services\BlogSlugService;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    protected static ?string $navigationLabel = 'Tags';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHashtag;

    protected static string|\UnitEnum|null $navigationGroup = 'Blog';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Legacy name')->required(),
            Toggle::make('is_active')->default(true),
            Tabs::make(__('Tag translations'))->tabs([
                Tab::make(__('English'))->schema([
                    TextInput::make('label.en')->label(__('blog.form.tag_name'))->required(),
                    TextInput::make('slugs.en')->label(__('blog.form.slug').' (EN)')->required(),
                    Textarea::make('description.en')->label(__('blog.form.tag_description'))->rows(3),
                ]),
                Tab::make(__('Arabic'))->schema([
                    TextInput::make('label.ar')->label(__('blog.form.tag_name'))->required(),
                    TextInput::make('slugs.ar')->label(__('blog.form.slug').' (AR)')->required(),
                    Textarea::make('description.ar')->label(__('blog.form.tag_description'))->rows(3),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('label')->getStateUsing(fn ($record) => $record->displayName('en')),
            TextColumn::make('slug_en')->label('Slug EN')->getStateUsing(fn ($record) => $record->slugForLocale('en')),
            TextColumn::make('posts_count')->counts('posts'),
            IconColumn::make('is_active')->boolean(),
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

    public static function syncSlugs(Tag $tag, array $data): void
    {
        app(BlogSlugService::class)->syncTagSlugs($tag, $data['slugs'] ?? []);
    }
}