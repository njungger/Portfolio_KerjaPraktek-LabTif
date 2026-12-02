<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class mata_kuliah extends Model
{
    use HasFactory;
    protected $table = 'mata_kuliah';
    protected $fillable = ['nama_matKul','id_lab'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }
}
