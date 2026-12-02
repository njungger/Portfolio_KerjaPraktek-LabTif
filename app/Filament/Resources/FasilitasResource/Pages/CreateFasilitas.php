<?php

namespace App\Filament\Resources\FasilitasResource\Pages;

use App\Models\fasilitas_lab;
use Filament\Pages\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\FasilitasResource;

class CreateFasilitas extends CreateRecord
{
    protected static string $resource = FasilitasResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        //insert the student
        $record =  static::getModel()::create($data);

        // Create a new publikasi_lab model instance
        $fasilitas_lab = new fasilitas_lab();
        $fasilitas_lab->id_lab = $data['id_lab'];
        $fasilitas_lab->jumlah = $data['jumlah'];

        // Assuming 'id' is the foreign key linking to publikasi_lab
        $fasilitas_lab->id_fasilitas = $record->id; 

        // Save the publikasi_lab model to insert the data
        $fasilitas_lab->save();

        return $record;
    }
}
