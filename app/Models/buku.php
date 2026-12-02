<?php

namespace App\Models;

use App\Models\buku_penulis;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class buku extends Model
{
    use HasFactory;
    protected $table = 'buku';
    protected $fillable = ['isbn', 'judul_buku', 'tanggal', 'kota'];

    public function buku_penulis(): HasMany
    {
        return $this->hasMany(buku_penulis::class, 'id_buku', 'id');
    }

}
