<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class publikasi_penulis extends Model
{
    use HasFactory;
    protected $table = 'publikasi_penulis';
    protected $fillable = ['id_publikasi', 'id_dosen'];

    public function publikasi(): BelongsTo
    {
        return $this->belongsTo(publikasi::class, 'id_publikasi', 'id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(dosen::class, 'id_dosen', 'id');
    }

}
