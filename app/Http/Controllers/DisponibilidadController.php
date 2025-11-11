<?php

namespace App\Http\Controllers;

use App\Models\Disponibilidad;
use App\Models\Aula;
use App\Models\Horario;
use Illuminate\Http\Request;

class DisponibilidadController extends Controller
{
    public function index()
    {
        $disponibilidades = Disponibilidad::with(['aula', 'horario'])->get();
        return view('disponibilidades.index', compact('disponibilidades'));
    }

    public function create()
    {
        $aulas = Aula::all();
        $horarios = Horario::all();
        return view('disponibilidades.create', compact('aulas', 'horarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'horario_id' => 'required|exists:horarios,id',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'estado' => 'required|string', // E.g., "Ocupado", "Disponible"
        ]);

        Disponibilidad::create($request->all());

        return redirect()->route('disponibilidades.index')->with('success', 'Disponibilidad creada exitosamente.');
    }

    public function show(Disponibilidad $disponibilidad)
    {
        return view('disponibilidades.show', compact('disponibilidad'));
    }

    public function edit(Disponibilidad $disponibilidad)
    {
        $aulas = Aula::all();
        $horarios = Horario::all();
        return view('disponibilidades.edit', compact('disponibilidad', 'aulas', 'horarios'));
    }

    public function update(Request $request, Disponibilidad $disponibilidad)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'horario_id' => 'required|exists:horarios,id',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'estado' => 'required|string',
        ]);

        $disponibilidad->update($request->all());

        return redirect()->route('disponibilidades.index')->with('success', 'Disponibilidad actualizada exitosamente.');
    }

    public function destroy(Disponibilidad $disponibilidad)
    {
        $disponibilidad->delete();
        return redirect()->route('disponibilidades.index')->with('success', 'Disponibilidad eliminada exitosamente.');
    }
}