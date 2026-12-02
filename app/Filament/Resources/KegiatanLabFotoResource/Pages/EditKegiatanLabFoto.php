<?php

namespace App\Filament\Resources\KegiatanLabFotoResource\Pages;

use App\Filament\Resources\KegiatanLabFotoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanLabFoto extends EditRecord
{
    protected static string $resource = KegiatanLabFotoResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
