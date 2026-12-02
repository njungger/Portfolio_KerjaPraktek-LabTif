<?php

namespace App\Filament\Resources\BukuPenulisResource\Pages;

use App\Filament\Resources\BukuPenulisResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBukuPenulis extends ListRecords
{
    protected static string $resource = BukuPenulisResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
