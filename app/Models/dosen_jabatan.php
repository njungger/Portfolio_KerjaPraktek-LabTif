<?php

namespace App\Models;

use App\Models\dosen;
use App\Models\jabatan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class dosen_jabatan extends Model
{
    use HasFactory;
    protected $table = 'dosen_jabatan';
    protected $fillable = ['id_dosen', 'id_jabatan','dari_tahun','sampai_tahun'];
    
    public function dosen(): BelongsTo
    {
        return $this->belongsTo(dosen::class, 'id_dosen', 'id');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(jabatan::class, 'id_jabatan', 'id');
    }

}
