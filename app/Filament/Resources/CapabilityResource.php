<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CapabilityResource\Pages\ManageCapabilities;
use App\Models\Capability;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class CapabilityResource extends Resource
{
    protected static ?string $model = Capability::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'capability';

    protected static ?string $pluralModelLabel = 'Capabilities';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Tab name')->required()->maxLength(40),
            TextInput::make('tagline')->label('Tab subtitle')->required()->maxLength(60),
            Textarea::make('headline')->required()->rows(2)->columnSpanFull(),
            Textarea::make('body')->label('Introduction')->rows(3)->columnSpanFull(),
            TextInput::make('quote')->label('Example request (optional)')->helperText('Shown as a quotation, e.g. “Nest, which tests are failing?”')->columnSpanFull(),
            Repeater::make('bullets')->label('Points')->schema([Textarea::make('text')->hiddenLabel()->rows(2)->required()])->reorderable()->defaultItems(0)->addActionLabel('Add point')->columnSpanFull(),
            FileUpload::make('image')->label('Image (optional)')->image()->disk('public')->directory('capabilities')->imageEditor()->columnSpanFull(),
            Toggle::make('show_in_strip')->label('List in the intro strip')->default(true),
            Toggle::make('is_visible')->label('Shown on site')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('name')->weight('medium'),
            TextColumn::make('tagline')->color('gray'),
            TextColumn::make('headline')->limit(60)->wrap(),
            ImageColumn::make('image')->disk('public'),
            ToggleColumn::make('is_visible')->label('Shown'),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCapabilities::route('/')];
    }
}
