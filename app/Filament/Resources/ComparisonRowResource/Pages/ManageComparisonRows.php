<?php

namespace App\Filament\Resources\ComparisonRowResource\Pages;

use App\Filament\Resources\ComparisonRowResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageComparisonRows extends ManageRecords
{
    protected static string $resource = ComparisonRowResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
