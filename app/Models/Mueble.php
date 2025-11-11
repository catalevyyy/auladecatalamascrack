<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mueble extends Model
{
    use HasFactory;

    protected $fillable = [
        'nroInventario',
        'nombre',
        'EsProyector',
        'Estado',
        'aula_id',
    ];

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }
}