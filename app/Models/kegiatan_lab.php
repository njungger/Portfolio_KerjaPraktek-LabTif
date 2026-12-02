<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kegiatan_lab extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_lab';
    protected $fillable = ['id_lab','id_kegiatan','nama_kegiatan', 'tanggal'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(kegiatan::class, 'id_kegiatan', 'id');
    }

    public function kegiatan_lab_foto(): HasMany
    {
        return $this->hasMany(kegiatan_lab_foto::class, 'id_kegiatan_lab', 'id');
    }
}
