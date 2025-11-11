<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'Nombre',
        'Especialidad',
    ];

    // 1:N -> Un Docente dicta muchas Materias
    public function materias()
    {
        return $this->hasMany(Materia::class);
    }
}