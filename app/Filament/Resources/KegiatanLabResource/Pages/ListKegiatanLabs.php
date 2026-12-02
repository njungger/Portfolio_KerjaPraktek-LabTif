<?php

namespace App\Filament\Resources\KegiatanLabResource\Pages;

use App\Filament\Resources\KegiatanLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanLabs extends ListRecords
{
    protected static string $resource = KegiatanLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
