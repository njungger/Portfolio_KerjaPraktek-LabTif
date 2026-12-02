<?php

namespace App\Filament\Resources\DosenResource\Pages;

use App\Models\dosen_jabatan;
use App\Models\dosen_pendidikan;
use Filament\Pages\Actions;
use Illuminate\Database\Eloquent\Model;
use App\Filament\Resources\DosenResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDosen extends CreateRecord
{
    protected static string $resource = DosenResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        //insert the dosen
        $record =  static::getModel()::create($data);

        // Create a new dosen_jabatan model instance
        $dosen_jabatan = new dosen_jabatan();
        $dosen_jabatan->id_jabatan = $data['id_jabatan'];
        $dosen_jabatan->dari_tahun = $data['dari_tahun'];
        $dosen_jabatan->sampai_tahun = $data['sampai_tahun'];

        // Assuming 'id' is the foreign key linking to dosen_jabatan
        $dosen_jabatan->id_dosen = $record->id; 

        // Save the dosen_jabatan model to insert the data
        $dosen_jabatan->save();


        // // Create a new dosen_pendidikan model instance
        // $dosen_pendidikan = new dosen_pendidikan();
        // $dosen_pendidikan->id_univ = $data['id_univ'];
        // $dosen_pendidikan->id_jenjang = $data['id_jenjang'];

        // // Assuming 'id' is the foreign key linking to dosen_pendidikan
        // $dosen_pendidikan->id_dosen = $record->id; 

        // // Save the dosen_pendidikan model to insert the data
        // $dosen_pendidikan->save();


        return $record;
    }
}
