<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class laboratorium extends Model
{
    use HasFactory;
    protected $table = 'laboratorium';
    protected $fillable = ['nama_lab', 'deskripsi'];

    public function pengabdian(): HasMany
    {
        return $this->hasMany(pengabdian::class, 'id_lab', 'id');
    }

    public function dosen(): HasMany
    {
        return $this->hasMany(dosen::class, 'id_lab', 'id');
    }

    public function mata_kuliah(): HasMany
    {
        return $this->hasMany(mata_kuliah::class, 'id_lab', 'id');
    }

    public function riset(): HasMany
    {
        return $this->hasMany(riset::class, 'id_lab', 'id');
    }

    public function buku_lab(): HasMany
    {
        return $this->hasMany(buku_lab::class, 'id_lab', 'id');
    }

    public function publikasi_lab(): HasMany
    {
        return $this->hasMany(publikasi_lab::class, 'id_lab', 'id');
    }

    public function fasilitas_lab(): HasMany
    {
        return $this->hasMany(fasilitas_lab::class, 'id_lab', 'id');
    }

    public function kegiatan_lab(): HasMany
    {
        return $this->hasMany(kegiatan_lab::class, 'id_lab', 'id');
    }
}