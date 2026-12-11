<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrincipleResource\Pages\ManagePrinciples;
use App\Models\Principle;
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

class PrincipleResource extends Resource
{
    protected static ?string $model = Principle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLightBulb;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('citation')->label('Attribution')->required()->helperText('e.g. Taiichi Ohno, 1988'),
            Select::make('source_id')->label('Cites source')->relationship('source', 'number')->getOptionLabelFromRecordUsing(fn ($r) => '['.$r->number.'] '.str($r->citation)->replace('*', '')->limit(70))->searchable(['citation'])->preload(),
            Textarea::make('headline')->required()->rows(2)->columnSpanFull(),
            Textarea::make('body')->label('The idea')->required()->rows(3)->columnSpanFull(),
            Textarea::make('application')->label('How NEST applies it')->required()->rows(3)->columnSpanFull(),
            Toggle::make('is_visible')->label('Shown on site')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('name')->weight('medium'),
            TextColumn::make('headline')->limit(60)->wrap(),
            TextColumn::make('source.number')->label('Source')->formatStateUsing(fn ($state) => '['.$state.']'),
            ToggleColumn::make('is_visible')->label('Shown'),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePrinciples::route('/')];
    }
}
