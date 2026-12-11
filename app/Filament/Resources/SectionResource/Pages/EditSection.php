<?php

namespace App\Filament\Resources\SectionResource\Pages;

use App\Filament\Resources\SectionResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditSection extends EditRecord
{
    protected static string $resource = SectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('View on site')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                ->url(fn () => route('home').'#'.$this->record->key, shouldOpenInNewTab: true),
        ];
    }

    /** Keep settings stored in "extra" that this form doesn't show. */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['extra'] = array_replace($this->record->extra ?? [], $data['extra'] ?? []);

        return $data;
    }
}
