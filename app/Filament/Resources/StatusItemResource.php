<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatusItemResource\Pages\ManageStatusItems;
use App\Models\StatusItem;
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

class StatusItemResource extends Resource
{
    protected static ?string $model = StatusItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 7;

    protected static ?string $modelLabel = 'status item';

    protected static ?string $pluralModelLabel = 'Status';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('label')->label('Status label')->required()->helperText('e.g. Verified'),
            Select::make('tone')->label('Colour')->options(\App\Models\StatusItem::TONES)->required()->default('pass'),
            TextInput::make('note'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('name')->weight('medium'),
            TextColumn::make('label')->badge()->color(fn ($record) => ['pass' => 'success', 'sim' => 'warning', 'fail' => 'danger'][$record->tone] ?? 'gray'),
            TextColumn::make('note')->color('gray'),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageStatusItems::route('/')];
    }
}
