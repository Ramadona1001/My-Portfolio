<?php

namespace App\Filament\Pages;

use App\Models\SiteConfiguration;
use App\Services\SiteConfigurationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\CanUseDatabaseTransactions;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Support\Exceptions\Halt;
use Throwable;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    use CanUseDatabaseTransactions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $title = 'Site Settings';

    protected static ?string $slug = 'settings';

    protected static ?int $navigationSort = 1;

    protected static string|\UnitEnum|null $navigationGroup = 'Site';

    public ?array $data = [];

    public function mount(SiteConfigurationService $settings): void
    {
        $this->form->fill($settings->formData());
    }

    public function save(SiteConfigurationService $settings): void
    {
        try {
            $this->beginDatabaseTransaction();

            $data = $this->form->getState();
            $settings->save($data);

            $this->commitDatabaseTransaction();
        } catch (Halt $exception) {
            $exception->shouldRollbackDatabaseTransaction() ?
                $this->rollBackDatabaseTransaction() :
                $this->commitDatabaseTransaction();

            return;
        } catch (Throwable $exception) {
            $this->rollBackDatabaseTransaction();

            throw $exception;
        }

        $this->form->fill($settings->formData());

        Notification::make()
            ->success()
            ->title('Settings saved')
            ->body('Your website has been updated.')
            ->send();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->operation('edit')
            ->model(fn () => SiteConfiguration::query()->firstOrCreate([]))
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Settings')->tabs([
                Tab::make('Branding')->schema([
                    Section::make('Logo & favicon')->schema([
                        SpatieMediaLibraryFileUpload::make('logo')
                            ->collection('logo')
                            ->model(fn () => SiteConfiguration::query()->firstOrCreate([]))
                            ->label('Site logo')
                            ->image()
                            ->helperText('Shown in the navigation when "Use logo image" is enabled.'),
                        SpatieMediaLibraryFileUpload::make('favicon')
                            ->collection('favicon')
                            ->model(fn () => SiteConfiguration::query()->firstOrCreate([]))
                            ->label('Favicon')
                            ->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/x-icon', 'image/vnd.microsoft.icon'])
                            ->helperText('Browser tab icon. SVG or PNG recommended.'),
                        TextInput::make('brand_initials')
                            ->label('Brand initials')
                            ->maxLength(10)
                            ->helperText('Used in the navbar when no logo image is shown.'),
                        Toggle::make('use_logo')
                            ->label('Use logo image in navbar')
                            ->inline(false),
                    ])->columns(2),
                ]),

                Tab::make('SEO & Tab Title')->schema([
                    Section::make('Default page SEO')->description('Used on the homepage and as fallback for other pages.')->schema([
                        Tabs::make('SEO translations')->tabs([
                            Tab::make('English')->schema([
                                TextInput::make('meta_title.en')->label('Tab title / Meta title')->required(),
                                Textarea::make('meta_description.en')->label('Meta description')->rows(3),
                                TextInput::make('meta_keywords.en')->label('Meta keywords'),
                                TextInput::make('og_title.en')->label('Open Graph title'),
                                Textarea::make('og_description.en')->label('Open Graph description')->rows(2),
                                TextInput::make('twitter_title.en')->label('Twitter title'),
                                Textarea::make('twitter_description.en')->label('Twitter description')->rows(2),
                            ]),
                            Tab::make('Arabic')->schema([
                                TextInput::make('meta_title.ar')->label('Tab title / Meta title')->required(),
                                Textarea::make('meta_description.ar')->label('Meta description')->rows(3),
                                TextInput::make('meta_keywords.ar')->label('Meta keywords'),
                                TextInput::make('og_title.ar')->label('Open Graph title'),
                                Textarea::make('og_description.ar')->label('Open Graph description')->rows(2),
                                TextInput::make('twitter_title.ar')->label('Twitter title'),
                                Textarea::make('twitter_description.ar')->label('Twitter description')->rows(2),
                            ]),
                        ]),
                        TextInput::make('robots')->label('Robots')->default('index, follow'),
                        SpatieMediaLibraryFileUpload::make('og_image')
                            ->collection('og_image')
                            ->model(fn () => SiteConfiguration::query()->firstOrCreate([]))
                            ->label('Default social share image')
                            ->image(),
                    ]),
                ]),

                Tab::make('Loader')->schema([
                    Section::make('Loading screen')->schema([
                        Toggle::make('loader_enabled')
                            ->label('Show loading screen on homepage')
                            ->inline(false),
                        Tabs::make('Loader text')->tabs([
                            Tab::make('English')->schema([
                                TextInput::make('loader_tag.en')->label('Top tag line'),
                                TextInput::make('loader_brand.en')->label('Brand text'),
                                TextInput::make('loader_status.en')->label('Status message'),
                            ]),
                            Tab::make('Arabic')->schema([
                                TextInput::make('loader_tag.ar')->label('Top tag line'),
                                TextInput::make('loader_brand.ar')->label('Brand text'),
                                TextInput::make('loader_status.ar')->label('Status message'),
                            ]),
                        ]),
                    ]),
                ]),

                Tab::make('Navigation')->schema([
                    Section::make('Menu links')->description('Main header navigation links. Use anchors like #about or full URLs.')->schema([
                        Repeater::make('menu_items')
                            ->label('Menu items')
                            ->schema([
                                TextInput::make('id')->hidden()->dehydrated(),
                                TextInput::make('label.en')->label('Label (English)')->required(),
                                TextInput::make('label.ar')->label('Label (Arabic)')->required(),
                                TextInput::make('url')->label('URL / Anchor')->placeholder('#contact')->required(),
                                TextInput::make('icon')->label('Icon class')->placeholder('fas fa-home'),
                                Toggle::make('is_active')->label('Active')->default(true),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add menu link'),
                    ]),
                    Section::make('Navbar button')->schema([
                        TextInput::make('nav_hire_label.en')->label('CTA button (English)'),
                        TextInput::make('nav_hire_label.ar')->label('CTA button (Arabic)'),
                    ])->columns(2),
                ]),

                Tab::make('Footer')->schema([
                    Section::make('Footer logo')->schema([
                        SpatieMediaLibraryFileUpload::make('footer_logo')
                            ->collection('footer_logo')
                            ->model(fn () => SiteConfiguration::query()->firstOrCreate([]))
                            ->label('Footer logo')
                            ->image()
                            ->helperText('Shown in the footer when "Use footer logo image" is enabled. SVG or PNG recommended.'),
                        Toggle::make('use_footer_logo')
                            ->label('Use footer logo image')
                            ->inline(false)
                            ->helperText('Replaces the initials and name in the footer brand area.'),
                    ])->columns(2),
                    Section::make('Footer content')->description('Text shown in the site footer. Contact details still come from your Profile.')->schema([
                        Tabs::make('Footer translations')->tabs([
                            Tab::make('English')->schema([
                                Textarea::make('footer_description.en')->label('Footer description')->rows(3),
                                TextInput::make('footer_quick_links_heading.en')->label('Quick links heading'),
                                TextInput::make('footer_services_heading.en')->label('Services heading'),
                                TextInput::make('footer_contact_heading.en')->label('Contact heading'),
                                TextInput::make('footer_rights.en')->label('Copyright suffix')->helperText('Shown after the year and name, e.g. "All rights reserved."'),
                            ]),
                            Tab::make('Arabic')->schema([
                                Textarea::make('footer_description.ar')->label('Footer description')->rows(3),
                                TextInput::make('footer_quick_links_heading.ar')->label('Quick links heading'),
                                TextInput::make('footer_services_heading.ar')->label('Services heading'),
                                TextInput::make('footer_contact_heading.ar')->label('Contact heading'),
                                TextInput::make('footer_rights.ar')->label('Copyright suffix'),
                            ]),
                        ]),
                    ]),
                    Section::make('Quick links')->description('Links in the footer quick links column. Use anchors like #about or full URLs.')->schema([
                        Repeater::make('footer_menu_items')
                            ->label('Footer links')
                            ->schema([
                                TextInput::make('id')->hidden()->dehydrated(),
                                TextInput::make('label.en')->label('Label (English)')->required(),
                                TextInput::make('label.ar')->label('Label (Arabic)')->required(),
                                TextInput::make('url')->label('URL / Anchor')->placeholder('#contact')->required(),
                                Toggle::make('is_active')->label('Active')->default(true),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add footer link'),
                    ]),
                    Section::make('Footer options')->schema([
                        Toggle::make('footer_show_newsletter')
                            ->label('Show newsletter signup')
                            ->inline(false),
                        Toggle::make('footer_show_services')
                            ->label('Show services column')
                            ->inline(false),
                        TextInput::make('footer_privacy_url')
                            ->label('Privacy policy page slug')
                            ->placeholder('privacy-policy')
                            ->alphaDash()
                            ->helperText('Page slug only, e.g. privacy-policy → /pages/privacy-policy'),
                        TextInput::make('footer_terms_url')
                            ->label('Terms page slug')
                            ->placeholder('terms-and-conditions')
                            ->alphaDash()
                            ->helperText('Page slug only, e.g. terms-and-conditions → /pages/terms-and-conditions'),
                    ])->columns(2),
                ]),

                Tab::make('Theme & Analytics')->schema([
                    Section::make('Theme colors')->schema([
                        ColorPicker::make('theme_primary')->label('Primary color'),
                        ColorPicker::make('theme_secondary')->label('Secondary color'),
                    ])->columns(2),
                    Section::make('Analytics')->schema([
                        TextInput::make('analytics_google')
                            ->label('Google Analytics ID')
                            ->placeholder('G-XXXXXXXXXX'),
                    ]),
                ]),
            ]),
        ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save settings')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('site-settings-form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make($this->getFormActions())
                        ->alignment('start')
                        ->fullWidth(false),
                ]),
        ]);
    }
}
