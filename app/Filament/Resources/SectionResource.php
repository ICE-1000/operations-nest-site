<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectionResource\Pages\EditSection;
use App\Filament\Resources\SectionResource\Pages\ListSections;
use App\Filament\Resources\SectionResource\RelationManagers\ItemsRelationManager;
use App\Models\Section;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as Box;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * The page's blocks. Each section has a fixed layout on the site (its key), so
 * sections are edited, hidden and reordered here, but not created or deleted.
 */
class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'section';

    protected static ?string $navigationLabel = 'Sections & order';

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        $is = fn (string ...$keys) => fn (?Section $record) => in_array($record?->key, $keys, true);

        return $schema->columns(1)->components([
            Box::make('Content')->columns(2)->schema([
                TextInput::make('name')->label('Name in the admin')->required(),
                TextInput::make('nav_label')->label('Menu label')->helperText('Fill in to list this section in the header and footer menus.')
                    ->hidden($is('hero', 'sources')),
                TextInput::make('eyebrow')
                    ->label(fn (?Section $record) => $record?->key === 'hero' ? 'Caption under the nest' : 'Small heading above the title')
                    ->visible($is('hero', 'intro', 'briefing')),
                Textarea::make('title')
                    ->label(fn (?Section $record) => $record?->key === 'hero' ? 'Word lit behind the nest' : 'Heading')
                    ->rows(2)->columnSpanFull(),
                Textarea::make('lead')
                    ->label(fn (?Section $record) => $record?->key === 'hero' ? 'Description of the animation (for screen readers)' : 'Introduction')
                    ->rows(4)->columnSpanFull()->hidden($is('sources')),
                Toggle::make('is_visible')->label('Shown on site'),
            ]),

            Box::make('Image')->columns(2)->collapsible()
                ->description(fn (?Section $record) => match ($record?->key) {
                    'hero' => 'Optional. Laid faintly over the animation.',
                    'evidence' => 'Optional. Replaces the example diagnosis with this picture.',
                    'intro' => 'Optional. Shown under the buttons.',
                    'briefing' => 'Optional. Shown beside the form.',
                    default => 'Optional. A wide image under the heading.',
                })
                ->hidden($is('sources', 'status', 'faq', 'value'))
                ->schema([
                    FileUpload::make('image')->image()->disk('public')->directory('sections')->imageEditor()->columnSpanFull(),
                    TextInput::make('image_alt')->label('Image description')->columnSpanFull(),
                ]),

            Box::make('Buttons')->columns(2)->visible($is('intro'))->schema([
                TextInput::make('extra.primary_label')->label('Main button text'),
                TextInput::make('extra.primary_link')->label('Main button link')->helperText('e.g. #briefing'),
                TextInput::make('extra.secondary_label')->label('Second button text'),
                TextInput::make('extra.secondary_link')->label('Second button link'),
            ]),

            Box::make('Labels')->visible($is('principles'))->schema([
                TextInput::make('extra.apply_label')->label('Label above each application'),
            ]),

            Box::make('Example diagnosis')->description('The chat-style example. Upload a section image instead to replace it with a picture.')
                ->columns(2)->visible($is('evidence'))->schema([
                    TextInput::make('extra.chat_question')->label('Question')->columnSpanFull(),
                    Textarea::make('extra.chat_answer')->label('Answer')->rows(2)->columnSpanFull(),
                    Repeater::make('extra.chat_steps')->label('Checks')->schema([
                        TextInput::make('text')->hiddenLabel()->required(),
                        Toggle::make('failed')->label('This is the failing check'),
                    ])->columns(2)->defaultItems(0)->reorderable()->columnSpanFull(),
                    TagsInput::make('extra.chat_sources')->label('Evidence chips')->columnSpanFull(),
                    TextInput::make('extra.chat_next_label')->label('Next step label'),
                    TextInput::make('extra.chat_next')->label('Next step'),
                    TextInput::make('extra.chat_caption')->label('Caption')->columnSpanFull(),
                ]),

            Box::make('Diagram labels')->columns(2)->visible($is('architecture'))->schema([
                TextInput::make('extra.device_label')->label('Laptop frame label'),
                TextInput::make('extra.gateway_title')->label('Gateway title'),
                TextInput::make('extra.gateway_text')->label('Gateway description')->columnSpanFull(),
            ]),

            Box::make('Column headings')->columns(2)->visible($is('comparison'))->schema([
                TextInput::make('extra.col_feature')->label('First column'),
                TextInput::make('extra.col_cloud')->label('Second column'),
                TextInput::make('extra.col_local')->label('Third column'),
                TextInput::make('extra.col_nest')->label('NEST column'),
            ]),

            Box::make('Headline figure')->columns(2)->visible($is('status'))->schema([
                TextInput::make('extra.big_number')->label('Figure'),
                TextInput::make('extra.big_label')->label('Caption'),
            ]),

            Box::make('Calculator')->columns(3)->visible($is('value'))->schema([
                TextInput::make('extra.hours_per_week')->label('Maintenance hours per developer per week')->numeric(),
                TextInput::make('extra.working_weeks')->label('Working weeks per year')->numeric(),
                TextInput::make('extra.week_length')->label('Hours in a full working week')->numeric(),
                TextInput::make('extra.source_number')->label('Cite source number')->numeric(),
                TextInput::make('extra.currency')->label('Currency symbol'),
                TextInput::make('extra.default_devs')->label('Default developers')->numeric(),
                TextInput::make('extra.max_devs')->label('Maximum developers')->numeric(),
                TextInput::make('extra.default_cost')->label('Default cost per hour')->numeric(),
                TextInput::make('extra.max_cost')->label('Maximum cost per hour')->numeric(),
                TextInput::make('extra.default_share')->label('Default share (%)')->numeric(),
                TextInput::make('extra.max_share')->label('Maximum share (%)')->numeric(),
                TextInput::make('extra.label_devs')->label('Developers label'),
                TextInput::make('extra.label_cost')->label('Cost label'),
                TextInput::make('extra.label_share')->label('Share label'),
                TextInput::make('extra.label_hours')->label('Hours result label'),
                TextInput::make('extra.label_value')->label('Value result label'),
                TextInput::make('extra.label_fte')->label('Hires result label'),
                Textarea::make('extra.note')->label('Note under the sliders')->rows(2)->columnSpanFull(),
            ]),

            Box::make('Form')->columns(2)->visible($is('briefing'))->schema([
                TextInput::make('extra.label_first')->label('Question label'),
                TextInput::make('extra.placeholder_first')->label('Question placeholder'),
                TagsInput::make('extra.team_sizes')->label('Team size choices')->reorderable()->columnSpanFull(),
                TextInput::make('extra.button')->label('Button text'),
                TextInput::make('extra.success')->label('Thank-you message'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->weight('medium')->description(fn (Section $record) => str($record->title)->limit(70)),
                TextColumn::make('nav_label')->label('Menu')->placeholder('—'),
                TextColumn::make('items_count')->counts('items')->label('Items')->placeholder('—')
                    ->formatStateUsing(fn ($state, Section $record) => in_array($record->key, Section::ITEM_SECTIONS) ? $state : null),
                ImageColumn::make('image')->disk('public'),
                ToggleColumn::make('is_visible')->label('Shown'),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->description('Drag to reorder the page. The hero stays at the top.')
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [ItemsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSections::route('/'),
            'edit' => EditSection::route('/{record}/edit'),
        ];
    }
}
