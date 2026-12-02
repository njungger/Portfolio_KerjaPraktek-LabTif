<?php

namespace App\Filament\Resources\FasilitasLabResource\Pages;

use App\Filament\Resources\FasilitasLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFasilitasLab extends EditRecord
{
    protected static string $resource = FasilitasLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
