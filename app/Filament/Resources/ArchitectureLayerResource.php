<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArchitectureLayerResource\Pages\ManageArchitectureLayers;
use App\Models\ArchitectureLayer;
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

class ArchitectureLayerResource extends Resource
{
    protected static ?string $model = ArchitectureLayer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServerStack;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'architecture layer';

    protected static ?string $pluralModelLabel = 'Architecture';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required(),
            TextInput::make('subtitle'),
            Select::make('zone')->options(['device' => 'Inside the laptop', 'cloud' => 'Outside (cloud)'])->required()->default('device'),
            Toggle::make('is_core')->label('Highlight as the core layer'),
            TagsInput::make('chips')->label('Components')->placeholder('Add a component and press Enter')->reorderable()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('title')->weight('medium'),
            TextColumn::make('zone')->badge()->formatStateUsing(fn ($state) => $state === 'cloud' ? 'Cloud' : 'Laptop'),
            TextColumn::make('chips')->badge()->separator(',')->limitList(4),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageArchitectureLayers::route('/')];
    }
}
