<?php

namespace App\Filament\Resources\BlogCategories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class BlogCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('General'))->schema([
                TextInput::make('slug')
                    ->label(__('Canonical slug (EN, legacy)'))
                    ->required()
                    ->maxLength(120)
                    ->alphaDash(),
                Select::make('parent_id')
                    ->label(__('Parent category'))
                    ->options(fn () => Category::query()->blog()->where('is_active', true)->orderBy('sort_order')->get()
                        ->mapWithKeys(fn (Category $c) => [$c->getKey() => $c->getTranslation('name', 'en')])
                        ->all())
                    ->searchable(),
                TextInput::make('sort_order')->label(__('Display order'))->numeric()->default(0),
                Toggle::make('is_active')->label(__('Active'))->default(true),
                Toggle::make('is_featured')->label(__('Featured'))->default(false),
            ])->columns(2),

            Section::make(__('URL slugs'))->schema([
                TextInput::make('slugs.en')->label(__('blog.form.slug').' (EN)')->required(),
                TextInput::make('slugs.ar')->label(__('blog.form.slug').' (AR)')->required(),
            ])->columns(2),

            Tabs::make(__('Content'))->tabs([
                Tab::make(__('English'))->schema(self::localeFields('en')),
                Tab::make(__('Arabic'))->schema(self::localeFields('ar')),
            ]),

            Section::make(__('Media'))->schema([
                FileUpload::make('image')
                    ->label(__('Category image'))
                    ->disk('public')
                    ->directory('blog/categories')
                    ->image(),
                TextInput::make('featured_image_alt.en')->label(__('blog.form.featured_image_alt').' (EN)'),
                TextInput::make('featured_image_alt.ar')->label(__('blog.form.featured_image_alt').' (AR)'),
            ])->columns(2),
        ]);
    }

    protected static function localeFields(string $locale): array
    {
        return [
            TextInput::make("name.{$locale}")
                ->label(__('blog.form.category_name'))
                ->required($locale === 'en'),
            Textarea::make("description.{$locale}")
                ->label(__('blog.form.category_description'))
                ->rows(4),
        ];
    }
}