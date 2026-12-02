<?php

namespace App\Filament\Resources\BukuResource\Pages;

use Illuminate\Database\Eloquent\Model;
use App\Models\buku_lab;
use App\Models\buku_penulis;
use Filament\Pages\Actions;
use App\Filament\Resources\BukuResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBuku extends CreateRecord
{
    protected static string $resource = BukuResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        //insert the student
        $record =  static::getModel()::create($data);

        // Create a new buku_lab model instance
        $buku_lab = new buku_lab();
        $buku_lab->id_lab = $data['id_lab'];

        // Assuming 'id' is the foreign key linking to buku_lab
        $buku_lab->id_buku = $record->id; 

        // Save the buku_lab model to insert the data
        $buku_lab->save();


        // Create a new buku_penulis model instance
        $penulis_buku = $data['id_dosen'];
        foreach ($penulis_buku as $dosen){
            $buku_penulis = new buku_penulis();
            $buku_penulis->id_dosen = $dosen;

            // Assuming 'id' is the foreign key linking to buku_penulis
            $buku_penulis->id_buku = $record->id; 

            // Save the buku_penulis model to insert the data
            $buku_penulis->save();
        }
        
        return $record;
    }
}
