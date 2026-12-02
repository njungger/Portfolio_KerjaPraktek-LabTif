<?php

namespace App\Filament\Resources\BukuResource\Pages;

use App\Filament\Resources\BukuResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBuku extends ViewRecord
{
    protected static string $resource = BukuResource::class;

    protected function getActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
