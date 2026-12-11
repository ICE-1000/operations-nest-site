<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComparisonRowResource\Pages\ManageComparisonRows;
use App\Models\ComparisonRow;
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

class ComparisonRowResource extends Resource
{
    protected static ?string $model = ComparisonRow::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 6;

    protected static ?string $modelLabel = 'comparison row';

    protected static ?string $pluralModelLabel = 'Comparison table';

    protected static ?string $recordTitleAttribute = 'feature';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('feature')->required()->columnSpanFull(),
            Textarea::make('cloud')->label('Cloud-based agents')->rows(2),
            Textarea::make('local')->label('Local IDE extensions')->rows(2),
            Textarea::make('nest')->label('NEST')->rows(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('feature')->weight('medium'),
            TextColumn::make('nest')->label('NEST')->limit(60)->wrap(),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageComparisonRows::route('/')];
    }
}
