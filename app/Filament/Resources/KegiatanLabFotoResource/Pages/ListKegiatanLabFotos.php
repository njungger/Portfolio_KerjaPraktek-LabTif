<?php

namespace App\Filament\Resources\KegiatanLabFotoResource\Pages;

use App\Filament\Resources\KegiatanLabFotoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanLabFotos extends ListRecords
{
    protected static string $resource = KegiatanLabFotoResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
