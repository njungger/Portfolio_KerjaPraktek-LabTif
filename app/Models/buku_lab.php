<?php

namespace App\Models;

use App\Models\buku;
use App\Models\laboratorium;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class buku_lab extends Model
{
    use HasFactory;
    protected $table = 'buku_lab';
    protected $fillable = ['id_lab', 'id_buku'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(buku::class, 'id_buku', 'id');
    }
}
