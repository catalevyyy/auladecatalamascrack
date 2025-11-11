<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foco extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'Tipo',
        'Ubicacion',
        'Intensidad',
        'aula_id',
    ];

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(HistorialFoco::class);
    }
}