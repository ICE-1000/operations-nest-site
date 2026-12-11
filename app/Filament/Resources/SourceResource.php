<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SourceResource\Pages\ManageSources;
use App\Models\Source;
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

class SourceResource extends Resource
{
    protected static ?string $model = Source::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Page content';

    protected static ?int $navigationSort = 9;

    protected static ?string $recordTitleAttribute = 'citation';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('number')->numeric()->required()->minValue(1)->helperText('Shown as [n] wherever it is cited.'),
            TextInput::make('link_label')->label('Link text')->placeholder('e.g. doi.org'),
            Textarea::make('citation')->required()->rows(3)->helperText('Wrap titles in *asterisks* to set them in italics.')->columnSpanFull(),
            TextInput::make('url')->label('Link')->url()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('number')->formatStateUsing(fn ($state) => '['.$state.']'),
            TextColumn::make('citation')->formatStateUsing(fn ($state) => str($state)->replace('*', ''))->wrap(),
            ])
            ->defaultSort('number')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSources::route('/')];
    }
}
