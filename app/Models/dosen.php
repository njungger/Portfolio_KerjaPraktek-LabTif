<?php

namespace App\Models;

use App\Models\buku_penulis;
use App\Models\laboratorium;
use App\Models\dosen_jabatan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class dosen extends Model
{
    use HasFactory;
    protected $table = 'dosen';
    protected $fillable = ['nip', 'nama', 'email', 'jenjang', 'id_lab', 'universitas','akun_scopus', 'akun_googleScholar', 'akun_sinta','foto'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }

    public function dosen_jabatan(): HasMany
    {
        return $this->hasMany(dosen_jabatan::class, 'id_dosen', 'id');
    }

    public function buku_penulis(): HasMany
    {
        return $this->hasMany(buku_penulis::class, 'id_dosen', 'id');
    }

    public function jabatanTerakhir(): HasOne
    {
        return $this->hasOne(dosen_jabatan::class, 'id_dosen', 'id')->latestOfMany();
    }

    public function jabatanSaatIni(): HasMany
    {
        return $this->hasMany(dosen_jabatan::class, 'id_dosen', 'id')
                    ->where('sampai_tahun', '>=', 2024);  // Hanya yang masa jabatannya masih aktif
    }
}
