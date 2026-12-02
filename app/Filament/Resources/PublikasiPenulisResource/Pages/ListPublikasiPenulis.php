<?php

namespace App\Filament\Resources\PublikasiPenulisResource\Pages;

use App\Filament\Resources\PublikasiPenulisResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPublikasiPenulis extends ListRecords
{
    protected static string $resource = PublikasiPenulisResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
