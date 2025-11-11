<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AireAcondicionado extends Model
{
    use HasFactory;

    // Nombre de la tabla, ya que Laravel buscaría "aire_acondicionados"
    protected $table = 'aire_acondicionados';

    protected $fillable = [
        'MarcaModelo',
        'Estado',
        'mantenimiento',
        'aula_id',
    ];

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(HistorialUsoAireAcondicionado::class);
    }
}