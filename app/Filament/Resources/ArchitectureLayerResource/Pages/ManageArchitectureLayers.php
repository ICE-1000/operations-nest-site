<?php

namespace App\Filament\Resources\ArchitectureLayerResource\Pages;

use App\Filament\Resources\ArchitectureLayerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageArchitectureLayers extends ManageRecords
{
    protected static string $resource = ArchitectureLayerResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
