<?php

namespace App\Filament\Resources\RisetResource\Pages;

use App\Filament\Resources\RisetResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRiset extends EditRecord
{
    protected static string $resource = RisetResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
