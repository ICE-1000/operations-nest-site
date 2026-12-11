<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** Site-wide text and images: name, logo, search listing and footer. */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Site settings';

    private const KEYS = ['site_name', 'site_title', 'meta_description', 'logo', 'favicon', 'og_image', 'footer_tagline', 'footer_credit', 'copyright'];

    public ?array $data = [];

    public function mount(): void
    {
        $values = Setting::all_values();
        $this->form->fill(collect(self::KEYS)->mapWithKeys(fn ($k) => [$k => $values[$k] ?? null])->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Brand')->columns(2)->schema([
                    TextInput::make('site_name')->label('Wordmark')->helperText('Shown beside the logo, e.g. nest')->required(),
                    TextInput::make('copyright')->label('Copyright holder'),
                    FileUpload::make('logo')->label('Logo mark')->helperText('Optional. Replaces the drawn nest mark. A square PNG or SVG works best.')
                        ->image()->disk('public')->directory('brand')->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/webp', 'image/jpeg']),
                    FileUpload::make('favicon')->label('Browser tab icon')->image()->disk('public')->directory('brand'),
                ]),
                Section::make('Search and sharing')->columns(2)->schema([
                    TextInput::make('site_title')->label('Page title')->required()->columnSpanFull(),
                    Textarea::make('meta_description')->label('Description')->rows(3)->maxLength(300)->columnSpanFull(),
                    FileUpload::make('og_image')->label('Sharing image')->helperText('Shown when the link is shared. 1200 × 630 works best.')
                        ->image()->disk('public')->directory('brand')->columnSpanFull(),
                ]),
                Section::make('Footer')->columns(2)->schema([
                    TextInput::make('footer_tagline')->label('Tagline'),
                    TextInput::make('footer_credit')->label('Credit line'),
                ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s']),
                        Action::make('view')->label('View site')->color('gray')->url(route('home'), shouldOpenInNewTab: true),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        Setting::put($this->form->getState());

        Notification::make()->success()->title('Settings saved')->send();
    }
}
