<?php

namespace App\Filament\Resources\DosenJabatanResource\Pages;

use App\Filament\Resources\DosenJabatanResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDosenJabatans extends ListRecords
{
    protected static string $resource = DosenJabatanResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
