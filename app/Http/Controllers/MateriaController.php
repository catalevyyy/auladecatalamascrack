<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\Docente; // Importamos Docente para el dropdown
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index()
    {
        $materias = Materia::with('docente')->get(); // Carga la relación con docente
        return view('materias.index', compact('materias'));
    }

    public function create()
    {
        $docentes = Docente::all(); // Pasa la lista de docentes a la vista
        return view('materias.create', compact('docentes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nombre' => 'required|string|max:255',
            'Carrera' => 'required|string|max:255',
            'Año' => 'required|integer|min:1|max:6',
            'TipoCursada' => 'required|string',
            'docente_id' => 'nullable|exists:docentes,id', // 'nullable' por el 'set null'
        ]);

        Materia::create($request->all());

        return redirect()->route('materias.index')->with('success', 'Materia creada exitosamente.');
    }

    public function show(Materia $materia)
    {
        return view('materias.show', compact('materia'));
    }

    public function edit(Materia $materia)
    {
        $docentes = Docente::all(); // También pasamos los docentes a la vista de edición
        return view('materias.edit', compact('materia', 'docentes'));
    }

    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'Nombre' => 'required|string|max:255',
            'Carrera' => 'required|string|max:255',
            'Año' => 'required|integer|min:1|max:6',
            'TipoCursada' => 'required|string',
            'docente_id' => 'nullable|exists:docentes,id',
        ]);

        $materia->update($request->all());

        return redirect()->route('materias.index')->with('success', 'Materia actualizada exitosamente.');
    }

    public function destroy(Materia $materia)
    {
        $materia->delete();
        return redirect()->route('materias.index')->with('success', 'Materia eliminada exitosamente.');
    }
}