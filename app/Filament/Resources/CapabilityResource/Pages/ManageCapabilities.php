<?php

namespace App\Filament\Resources\CapabilityResource\Pages;

use App\Filament\Resources\CapabilityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCapabilities extends ManageRecords
{
    protected static string $resource = CapabilityResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
