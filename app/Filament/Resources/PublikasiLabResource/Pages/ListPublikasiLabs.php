<?php

namespace App\Filament\Resources\PublikasiLabResource\Pages;

use App\Filament\Resources\PublikasiLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPublikasiLabs extends ListRecords
{
    protected static string $resource = PublikasiLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
