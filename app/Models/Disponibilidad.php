<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disponibilidad extends Model
{
    use HasFactory;

    // Nombre de la tabla, ya que Laravel buscaría "disponibilidads"
    protected $table = 'disponibilidads'; 

    protected $fillable = [
        'aula_id',
        'horario_id',
        'fecha',
        'hora',
        'estado',
    ];

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }

    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class);
    }
}