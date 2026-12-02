<?php

namespace App\Filament\Resources\BukuLabResource\Pages;

use App\Filament\Resources\BukuLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBukuLabs extends ListRecords
{
    protected static string $resource = BukuLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
