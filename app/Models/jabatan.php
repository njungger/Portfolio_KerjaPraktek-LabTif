<?php

namespace App\Models;

use App\Models\laboratorium;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class jabatan extends Model
{
    use HasFactory;
    protected $table = 'jabatan';
    protected $fillable = ['jabatan', 'id_lab'];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(laboratorium::class, 'id_lab', 'id');
    }

    public function dosen_jabatan(): HasMany
    {
        return $this->hasMany(dosen_jabatan::class, 'id_jabatan', 'id');
    }
}
