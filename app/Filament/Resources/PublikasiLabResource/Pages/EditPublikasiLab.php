<?php

namespace App\Filament\Resources\PublikasiLabResource\Pages;

use App\Filament\Resources\PublikasiLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPublikasiLab extends EditRecord
{
    protected static string $resource = PublikasiLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
