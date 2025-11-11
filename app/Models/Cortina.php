<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cortina extends Model
{
    use HasFactory;

    protected $fillable = [
        'Ubicacion',
        'Estado',
        'aula_id',
    ];

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }
}