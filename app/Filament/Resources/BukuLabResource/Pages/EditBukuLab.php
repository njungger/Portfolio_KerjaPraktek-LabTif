<?php

namespace App\Filament\Resources\BukuLabResource\Pages;

use App\Filament\Resources\BukuLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBukuLab extends EditRecord
{
    protected static string $resource = BukuLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
