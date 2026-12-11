<?php

namespace App\Filament\Resources\SafeguardResource\Pages;

use App\Filament\Resources\SafeguardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSafeguards extends ManageRecords
{
    protected static string $resource = SafeguardResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
