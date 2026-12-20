<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\PostStatus;
use App\Models\BlogAuthor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Publishing'))->schema([
                Select::make('status')
                    ->label(__('Status'))
                    ->options(PostStatus::options())
                    ->required()
                    ->default(PostStatus::Draft->value)
                    ->live(),
                Select::make('category_id')
                    ->label(__('blog.categories.singular'))
                    ->relationship('category', 'slug', fn ($query) => $query->where('type', 'blog'))
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', 'en'))
                    ->searchable()
                    ->preload(),
                Select::make('blog_author_id')
                    ->label(__('Author'))
                    ->options(fn () => BlogAuthor::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                    ->searchable(),
                TextInput::make('author_name')->label(__('Author display name (override)'))->maxLength(255),
                TextInput::make('read_time_minutes')->label(__('Read time (minutes)'))->numeric()->default(5),
                Toggle::make('is_featured')->label(__('Featured')),
                Toggle::make('is_pinned')->label(__('Pinned')),
                DateTimePicker::make('published_at')->label(__('Publication date')),
                DateTimePicker::make('scheduled_at')
                    ->label(__('Scheduled publication'))
                    ->visible(fn ($get) => $get('status') === PostStatus::Scheduled->value),
                Toggle::make('locale_published.en')->label(__('Publish in English'))->default(true),
                Toggle::make('locale_published.ar')->label(__('Publish in Arabic'))->default(true),
            ])->columns(2),

            Section::make(__('URL slugs'))->schema([
                TextInput::make('slug_locales.en')
                    ->label(__('blog.form.slug').' (EN)')
                    ->required()
                    ->alphaDash()
                    ->maxLength(120)
                    ->live(onBlur: true),
                TextInput::make('slug_locales.ar')
                    ->label(__('blog.form.slug').' (AR)')
                    ->required()
                    ->maxLength(120),
            ])->columns(2),

            Section::make(__('Tags'))->schema([
                Select::make('tags')
                    ->label(__('Tags'))
                    ->relationship('tags', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->displayName('en'))
                    ->multiple()
                    ->searchable()
                    ->preload(),
            ]),

            Tabs::make(__('Content'))->tabs([
                Tab::make(__('English'))->schema(self::translationFields('en')),
                Tab::make(__('Arabic'))->schema(self::translationFields('ar')),
            ]),

            Section::make(__('Media'))->schema([
                SpatieMediaLibraryFileUpload::make('featured')
                    ->label(__('Featured image'))
                    ->collection('featured')
                    ->image()
                    ->conversion('webp')
                    ->responsiveImages(),
                TextInput::make('featured_image_alt.en')->label(__('blog.form.featured_image_alt').' (EN)'),
                TextInput::make('featured_image_alt.ar')->label(__('blog.form.featured_image_alt').' (AR)'),
                SpatieMediaLibraryFileUpload::make('author_avatar')
                    ->label(__('Author avatar'))
                    ->collection('author')
                    ->image()
                    ->conversion('thumb')
                    ->responsiveImages(),
            ])->columns(2),

            Section::make(__('SEO'))->schema([
                Tabs::make(__('SEO by language'))->tabs([
                    Tab::make(__('English'))->schema(self::seoFields('en')),
                    Tab::make(__('Arabic'))->schema(self::seoFields('ar')),
                ]),
                TextInput::make('seo.canonical_url')->label(__('Canonical URL'))->url(),
                TextInput::make('seo.robots')->label(__('Robots'))->placeholder('index, follow'),
                TextInput::make('seo.og_image')->label(__('Open Graph image URL')),
            ]),

            Section::make(__('blog.form.legacy_fields'))->collapsed()->schema([
                Tabs::make(__('Legacy'))->tabs([
                    Tab::make(__('English'))->schema(self::legacyFields('en')),
                    Tab::make(__('Arabic'))->schema(self::legacyFields('ar')),
                ]),
            ]),
        ]);
    }

    protected static function translationFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")
                ->label(__('blog.form.title'))
                ->required($locale === 'en')
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set, callable $get) use ($locale): void {
                    if ($locale !== 'en' || filled($get('slug_locales.en'))) {
                        return;
                    }

                    $set('slug_locales.en', \Illuminate\Support\Str::slug((string) $state));
                }),
            Textarea::make("excerpt.{$locale}")
                ->label(__('blog.form.short_description'))
                ->rows(2),
            Textarea::make("intro.{$locale}")
                ->label(__('blog.form.intro'))
                ->rows(3),
            RichEditor::make("body.{$locale}")
                ->label(__('blog.form.body'))
                ->columnSpanFull(),
            TextInput::make("focus_keyword.{$locale}")
                ->label(__('blog.form.focus_keyword')),
        ];
    }

    protected static function legacyFields(string $locale): array
    {
        return [
            TextInput::make("heading_1.{$locale}")->label(__('blog.form.heading_1')),
            TextInput::make("heading_2.{$locale}")->label(__('blog.form.heading_2')),
            Textarea::make("paragraph_1.{$locale}")->label(__('blog.form.paragraph_1'))->rows(3),
            Textarea::make("paragraph_2.{$locale}")->label(__('blog.form.paragraph_2'))->rows(3),
            Textarea::make("paragraph_3.{$locale}")->label(__('blog.form.paragraph_3'))->rows(3),
            Textarea::make("paragraph_4.{$locale}")->label(__('blog.form.paragraph_4'))->rows(3),
            TextInput::make("list_item_1.{$locale}")->label(__('blog.form.list_item_1')),
            TextInput::make("list_item_2.{$locale}")->label(__('blog.form.list_item_2')),
            TextInput::make("list_item_3.{$locale}")->label(__('blog.form.list_item_3')),
            Textarea::make("quote.{$locale}")->label(__('blog.form.quote'))->rows(2),
            TextInput::make("read_time_label.{$locale}")->label(__('blog.form.read_time_label')),
        ];
    }

    protected static function seoFields(string $locale): array
    {
        return [
            TextInput::make("seo.meta_title.{$locale}")->label(__('blog.form.meta_title')),
            Textarea::make("seo.meta_description.{$locale}")->label(__('blog.form.meta_description'))->rows(3),
            TextInput::make("seo.meta_keywords.{$locale}")->label(__('blog.form.meta_keywords')),
            TextInput::make("seo.focus_keyword.{$locale}")->label(__('blog.form.focus_keyword')),
            TextInput::make("seo.secondary_keywords.{$locale}")->label(__('blog.form.secondary_keywords')),
            TextInput::make("seo.og_title.{$locale}")->label(__('blog.form.og_title')),
            Textarea::make("seo.og_description.{$locale}")->label(__('blog.form.og_description'))->rows(2),
        ];
    }
}