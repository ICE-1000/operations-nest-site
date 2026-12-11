<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BriefingRequestResource\Pages\ManageBriefingRequests;
use App\Models\BriefingRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

/** Requests sent from the "private briefing" form on the site. */
class BriefingRequestResource extends Resource
{
    protected static ?string $model = BriefingRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?string $modelLabel = 'briefing request';

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $new = BriefingRequest::where('status', 'new')->count();

        return $new ? (string) $new : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('company')->disabled(),
            TextInput::make('team_size')->disabled(),
            Textarea::make('first_task')->label('What they would hand to NEST first')->disabled()->rows(3)->columnSpanFull(),
            Select::make('status')->options(BriefingRequest::STATUSES)->required(),
            Textarea::make('notes')->label('Internal notes')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
                TextColumn::make('name')->weight('medium')->searchable()->description(fn (BriefingRequest $r) => $r->company),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('team_size')->label('Team'),
                TextColumn::make('first_task')->label('First task')->limit(50)->wrap()->color('gray'),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn ($state) => BriefingRequest::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => ['new' => 'warning', 'contacted' => 'info', 'scheduled' => 'success'][$state] ?? 'gray'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([SelectFilter::make('status')->options(BriefingRequest::STATUSES)])
            ->recordActions([
                Action::make('email')->label('Reply')->icon('heroicon-o-envelope')->color('gray')
                    ->url(fn (BriefingRequest $r) => 'mailto:'.$r->email.'?subject='.rawurlencode('Your NEST briefing')),
                EditAction::make()->label('Open'),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBriefingRequests::route('/')];
    }
}
