<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialFoco extends Model
{
    use HasFactory;

    // Nombre de la tabla, ya que Laravel buscaría "historial_focos"
    protected $table = 'historial_focos';

    protected $fillable = [
        'foco_id',
        'fecha',
        'HoraInicio',
        'HoraFin',
        'estado',
    ];

    public function foco(): BelongsTo
    {
        return $this->belongsTo(Foco::class);
    }
}