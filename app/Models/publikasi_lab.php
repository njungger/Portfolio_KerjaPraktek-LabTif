<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class publikasi_lab extends Model
{
    use HasFactory;
    protected $table = 'publikasi_lab';
    protected $fillable = ['id_publikasi', 'id_lab'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }

    public function publikasi(): BelongsTo
    {
        return $this->belongsTo(publikasi::class, 'id_publikasi', 'id');
    }

}
