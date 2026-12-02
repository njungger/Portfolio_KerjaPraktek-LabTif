<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pengabdian extends Model
{
    use HasFactory;
    protected $table = 'pengabdian';
    protected $fillable = ['judul_pengabdian', 'tanggal', 'id_lab'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }
}
