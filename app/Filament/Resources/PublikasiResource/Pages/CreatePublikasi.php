<?php

namespace App\Filament\Resources\PublikasiResource\Pages;

use App\Models\publikasi_lab;
use App\Models\publikasi_penulis;
use Filament\Pages\Actions;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\PublikasiResource;

class CreatePublikasi extends CreateRecord
{
    protected static string $resource = PublikasiResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        //insert the student
        $record =  static::getModel()::create($data);

        // Create a new publikasi_lab model instance
        $publikasi_lab = new publikasi_lab();
        $publikasi_lab->id_lab = $data['id_lab'];

        // Assuming 'id' is the foreign key linking to publikasi_lab
        $publikasi_lab->id_publikasi = $record->id; 

        // Save the publikasi_lab model to insert the data
        $publikasi_lab->save();

        // Create a new buku_penulis model instance
        $penulis_publikasi = $data['id_dosen'];
        foreach ($penulis_publikasi as $dosen){
            $publikasi_penulis = new publikasi_penulis();
            $publikasi_penulis->id_dosen = $dosen;

            // Assuming 'id' is the foreign key linking to publikasi_penulis
            $publikasi_penulis->id_publikasi = $record->id; 

            // Save the publikasi_penulis model to insert the data
            $publikasi_penulis->save();
        }


        return $record;
    }
}
