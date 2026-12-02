<?php

namespace App\Filament\Resources\LaboratoriumResource\Pages;

use App\Filament\Resources\LaboratoriumResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLaboratorium extends ViewRecord
{
    protected static string $resource = LaboratoriumResource::class;

    protected function getActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
