<?php

namespace App\Filament\Resources\PublikasiPenulisResource\Pages;

use App\Filament\Resources\PublikasiPenulisResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPublikasiPenulis extends EditRecord
{
    protected static string $resource = PublikasiPenulisResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
