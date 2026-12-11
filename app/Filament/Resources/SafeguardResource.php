<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SafeguardResource\Pages\ManageSafeguards;
use App\Models\Safeguard;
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

class SafeguardResource extends Resource
{
    protected static ?string $model = Safeguard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'safeguard level';

    protected static ?string $pluralModelLabel = 'Safeguards';

    protected static ?string $recordTitleAttribute = 'level';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('level')->label('Level label')->required()->helperText('e.g. Asks every time'),
            Select::make('tone')->label('Colour')->options(\App\Models\Safeguard::TONES)->required()->default(1),
            Textarea::make('title')->required()->rows(2)->columnSpanFull(),
            Textarea::make('body')->label('Detail')->rows(3)->columnSpanFull(),
            Toggle::make('is_visible')->label('Shown on site')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('level')->badge()->color(fn ($record) => match ($record->tone) { 1, 2 => 'success', 3 => 'gray', 4 => 'warning', default => 'danger' }),
            TextColumn::make('title')->limit(70)->wrap(),
            ToggleColumn::make('is_visible')->label('Shown'),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSafeguards::route('/')];
    }
}
