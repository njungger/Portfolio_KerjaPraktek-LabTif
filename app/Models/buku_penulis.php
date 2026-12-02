<?php

namespace App\Models;

use App\Models\buku;
use App\Models\dosen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class buku_penulis extends Model
{
    use HasFactory;
    protected $table = 'buku_penulis';
    protected $fillable = ['id_dosen', 'id_buku'];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(dosen::class, 'id_dosen', 'id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(buku::class, 'id_buku', 'id');
    }
}
