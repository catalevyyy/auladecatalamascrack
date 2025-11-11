<?php

namespace App\Http\Controllers;

use App\Models\Cortina;
use App\Models\Aula;
use Illuminate\Http\Request;

class CortinaController extends Controller
{
    public function index()
    {
        $cortinas = Cortina::with('aula')->get();
        return view('cortinas.index', compact('cortinas'));
    }

    public function create()
    {
        $aulas = Aula::all();
        return view('cortinas.create', compact('aulas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Ubicacion' => 'required|string',
            'Estado' => 'required|string', // "extendida", "media altura", "guardada"
            'aula_id' => 'required|exists:aulas,id',
        ]);

        Cortina::create($request->all());

        return redirect()->route('cortinas.index')->with('success', 'Cortina creada exitosamente.');
    }

    public function show(Cortina $cortina)
    {
        return view('cortinas.show', compact('cortina'));
    }

    public function edit(Cortina $cortina)
    {
        $aulas = Aula::all();
        return view('cortinas.edit', compact('cortina', 'aulas'));
    }

    public function update(Request $request, Cortina $cortina)
    {
        $request->validate([
            'Ubicacion' => 'required|string',
            'Estado' => 'required|string',
            'aula_id' => 'required|exists:aulas,id',
        ]);

        $cortina->update($request->all());

        return redirect()->route('cortinas.index')->with('success', 'Cortina actualizada exitosamente.');
    }

    public function destroy(Cortina $cortina)
    {
        $cortina->delete();
        return redirect()->route('cortinas.index')->with('success', 'Cortina eliminada exitosamente.');
    }
}