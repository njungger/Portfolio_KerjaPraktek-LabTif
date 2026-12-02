<?php

namespace App\Filament\Resources\BukuPenulisResource\Pages;

use App\Filament\Resources\BukuPenulisResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBukuPenulis extends EditRecord
{
    protected static string $resource = BukuPenulisResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
