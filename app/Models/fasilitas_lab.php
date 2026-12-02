<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class fasilitas_lab extends Model
{
    use HasFactory;
    protected $table = 'fasilitas_lab';
    protected $fillable = ['id_fasilitas', 'id_lab', 'jumlah'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }

    public function fasilitas(): BelongsTo
    {
        return $this->belongsTo(fasilitas::class, 'id_fasilitas', 'id');
    }

}
