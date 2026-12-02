<?php

namespace App\Filament\Resources\FasilitasLabResource\Pages;

use App\Filament\Resources\FasilitasLabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFasilitasLabs extends ListRecords
{
    protected static string $resource = FasilitasLabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
