<?php

namespace App\Filament\Resources\HomepageSections\Schemas;

use App\Models\HomepageSection;
use App\Support\HomepageSectionRegistry;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class HomepageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        $components = [
            Placeholder::make('guide')
                ->label('What this section does')
                ->content(function (?HomepageSection $record, Get $get): HtmlString {
                    $key = $record?->key ?? $get('key');

                    if (! $key) {
                        return new HtmlString('<p class="text-gray-500">Choose a section type to see details.</p>');
                    }

                    $description = HomepageSectionRegistry::description($key);
                    $links = HomepageSectionRegistry::relatedLinksHtml($key);

                    return new HtmlString(
                        '<p class="mb-3 text-sm text-gray-600 dark:text-gray-300">'.e($description).'</p>'.$links->toHtml()
                    );
                })
                ->columnSpanFull(),

            Section::make('Visibility & order')->schema([
                Select::make('key')
                    ->label('Section')
                    ->options(collect(HomepageSectionRegistry::keys())->mapWithKeys(
                        fn (string $key) => [$key => HomepageSectionRegistry::label($key)]
                    ))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->disabledOn('edit')
                    ->live()
                    ->native(false),
                TextInput::make('sort_order')
                    ->label('Order on homepage')
                    ->numeric()
                    ->default(0)
                    ->required()
                    ->helperText('Lower numbers appear first. You can also drag rows on the list page.'),
                Toggle::make('is_enabled')
                    ->label('Show on homepage')
                    ->default(true)
                    ->inline(false),
            ])->columns(3),

            Tabs::make('Section text')->tabs([
                Tab::make('English')->schema([
                    TextInput::make('badge.en')->label('Small badge')->placeholder('e.g. About Me'),
                    TextInput::make('title.en')->label('Heading')->required(),
                    Textarea::make('subtitle.en')->label('Subheading')->rows(3),
                ]),
                Tab::make('Arabic')->schema([
                    TextInput::make('badge.ar')->label('Small badge'),
                    TextInput::make('title.ar')->label('Heading')->required(),
                    Textarea::make('subtitle.ar')->label('Subheading')->rows(3),
                ]),
            ]),

            Section::make('Call-to-action button')
                ->description('Only used by the bottom CTA section.')
                ->schema([
                    TextInput::make('settings.button_label.en')->label('Button label (English)'),
                    TextInput::make('settings.button_label.ar')->label('Button label (Arabic)'),
                ])
                ->columns(2)
                ->visible(fn (?HomepageSection $record, Get $get): bool => ($record?->key ?? $get('key')) === 'cta'),

            Placeholder::make('content_images_help')
                ->label('Images on the website')
                ->content(function (?HomepageSection $record): HtmlString {
                    if (! $record?->key) {
                        return new HtmlString('');
                    }

                    $stats = HomepageSectionRegistry::contentImageStats($record->key);

                    if (! $stats) {
                        return new HtmlString('');
                    }

                    $url = HomepageSectionRegistry::adminUrl($stats['resource']);
                    $message = "<strong>{$stats['with_images']}/{$stats['total']}</strong> {$stats['label']} have images.";

                    if ($stats['missing'] > 0) {
                        $message .= " <span class=\"text-warning-600\">{$stats['missing']} missing an image.</span>";
                    }

                    if ($url) {
                        $message .= ' <a href="'.e($url).'" class="text-primary-600 underline">Manage '.$stats['label'].' →</a>';
                    }

                    return new HtmlString('<p class="text-sm">'.$message.'</p>');
                })
                ->visible(fn (?HomepageSection $record): bool => $record && HomepageSectionRegistry::hasContentImages($record->key))
                ->columnSpanFull(),
        ];

        foreach (HomepageSectionRegistry::keys() as $sectionKey) {
            $mediaItems = HomepageSectionRegistry::mediaCollections($sectionKey);

            if ($mediaItems === []) {
                continue;
            }

            $uploadFields = [];

            foreach ($mediaItems as $collection => $config) {
                $field = SpatieMediaLibraryFileUpload::make($collection)
                    ->collection($collection)
                    ->label($config['label'])
                    ->helperText('Shown on the '.$sectionKey.' section of your homepage.')
                    ->conversion('webp')
                    ->responsiveImages();

                if (($config['accept'] ?? 'image') === 'pdf') {
                    $field->acceptedFileTypes(['application/pdf'])->downloadable();
                } else {
                    $field->image();
                }

                $uploadFields[] = $field;
            }

            $components[] = Section::make('Section images')
                ->description('Upload images for the '.HomepageSectionRegistry::label($sectionKey).' section.')
                ->schema($uploadFields)
                ->columns(count($uploadFields) > 1 ? 2 : 1)
                ->visible(fn (?HomepageSection $record, Get $get): bool => ($record?->key ?? $get('key')) === $sectionKey);
        }

        return $schema->components($components);
    }
}
