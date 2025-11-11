<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialUsoAireAcondicionado extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'historial_uso_aire_acondicionados';

    protected $fillable = [
        'aire_acondicionado_id',
        'fecha',
        'HoraInicio',
        'HoraFin',
        'Temperatura',
    ];

    public function aireAcondicionado(): BelongsTo
    {
        return $this->belongsTo(AireAcondicionado::class);
    }
}