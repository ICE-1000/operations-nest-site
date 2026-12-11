<?php

namespace App\Filament\Resources\SectionResource\RelationManagers;

use App\Models\Section;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Items';

    /** Field labels per section, so each list reads naturally. */
    private const LABELS = [
        'intro' => ['title' => 'Figure', 'body' => 'Caption'],
        'privacy' => ['title' => 'Heading', 'body' => 'Text'],
        'cost' => ['title' => 'Figure', 'body' => 'Explanation', 'meta' => 'Source line'],
        'evidence' => ['title' => 'Claim', 'body' => 'Explanation'],
        'who' => ['title' => 'Audience', 'body' => 'Text'],
    ];

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return in_array($ownerRecord->key, Section::ITEM_SECTIONS, true);
    }

    private function label(string $field, string $default): string
    {
        return self::LABELS[$this->getOwnerRecord()->key][$field] ?? $default;
    }

    public function form(Schema $schema): Schema
    {
        $key = $this->getOwnerRecord()->key;

        return $schema->components([
            TextInput::make('title')->label($this->label('title', 'Title'))->required()->columnSpanFull(),
            Textarea::make('body')->label($this->label('body', 'Text'))->rows(3)->columnSpanFull(),
            TextInput::make('meta')->label($this->label('meta', 'Source line'))->visible($key === 'cost'),
            Select::make('source_id')->label('Cites source')->relationship('source', 'number')
                ->getOptionLabelFromRecordUsing(fn ($r) => '['.$r->number.'] '.str($r->citation)->replace('*', '')->limit(70))
                ->preload()->visible(in_array($key, ['cost', 'who'])),
            FileUpload::make('image')->label('Image (optional)')->image()->disk('public')->directory('items')->imageEditor()
                ->visible(in_array($key, ['cost', 'who']))->columnSpanFull(),
            Toggle::make('is_visible')->label('Shown on site')->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')->label($this->label('title', 'Title'))->weight('medium'),
                TextColumn::make('body')->label($this->label('body', 'Text'))->limit(80)->wrap()->color('gray'),
                ImageColumn::make('image')->disk('public'),
                ToggleColumn::make('is_visible')->label('Shown'),
            ])
            ->reorderable('sort')
            ->defaultSort('sort')
            ->headerActions([
                CreateAction::make()->mutateDataUsing(fn (array $data) => $data + ['sort' => ($this->getOwnerRecord()->items()->max('sort') ?? 0) + 1]),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
