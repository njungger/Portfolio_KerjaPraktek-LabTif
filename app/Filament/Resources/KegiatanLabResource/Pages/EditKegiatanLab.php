<?php

namespace App\Filament\Resources\KegiatanLabResource\Pages;

use App\Filament\Resources\KegiatanLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanLab extends EditRecord
{
    protected static string $resource = KegiatanLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
