<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    /**
     * PRO-TIP: Para evitar errores de "Mass Assignment"
     * Agrega todos los campos de tu migración que quieres poder
     * rellenar desde un formulario.
     */
    protected $fillable = [
        'Nombre',
        'Ubicacion',
        'Capacidad',
    ];

    // --- Definición de Relaciones ---

    // 1:N -> Un Aula tiene muchos Muebles
    public function muebles()
    {
        return $this->hasMany(Mueble::class);
    }

    // 1:N -> Un Aula tiene muchas Cortinas
    public function cortinas()
    {
        return $this->hasMany(Cortina::class);
    }

    // 1:N -> Un Aula tiene muchos Focos
    public function focos()
    {
        return $this->hasMany(Foco::class);
    }

    // 1:1 -> Un Aula tiene un Aire Acondicionado
    public function aireAcondicionado()
    {
        return $this->hasOne(AireAcondicionado::class);
    }

    // 1:N -> Un Aula tiene muchas Reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
    
    // 1:N -> Un Aula tiene muchas Disponibilidades
    public function disponibilidades()
    {
        return $this->hasMany(Disponibilidad::class);
    }

    // N:M -> Un Aula puede ser usada por muchas Materias
    public function materias()
    {
        // Usamos la tabla pivot 'aula_materia' que creamos
        return $this->belongsToMany(Materia::class, 'aula_materia');
    }
}