<?php

namespace App\Http\Controllers;

use App\Models\Mueble;
use App\Models\Aula;
use Illuminate\Http\Request;

class MuebleController extends Controller
{
    public function index()
    {
        $muebles = Mueble::with('aula')->get();
        return view('muebles.index', compact('muebles'));
    }

    public function create()
    {
        $aulas = Aula::all();
        return view('muebles.create', compact('aulas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nroInventario' => 'required|string|unique:muebles',
            'nombre' => 'required|string',
            'EsProyector' => 'boolean',
            'Estado' => 'required|string',
            'aula_id' => 'required|exists:aulas,id',
        ]);

        Mueble::create($request->all());

        return redirect()->route('muebles.index')->with('success', 'Mueble creado exitosamente.');
    }

    public function show(Mueble $mueble)
    {
        return view('muebles.show', compact('mueble'));
    }

    public function edit(Mueble $mueble)
    {
        $aulas = Aula::all();
        return view('muebles.edit', compact('mueble', 'aulas'));
    }

    public function update(Request $request, Mueble $mueble)
    {
        $request->validate([
            'nroInventario' => 'required|string|unique:muebles,nroInventario,' . $mueble->id,
            'nombre' => 'required|string',
            'EsProyector' => 'boolean',
            'Estado' => 'required|string',
            'aula_id' => 'required|exists:aulas,id',
        ]);

        $mueble->update($request->all());

        return redirect()->route('muebles.index')->with('success', 'Mueble actualizado exitosamente.');
    }

    public function destroy(Mueble $mueble)
    {
        $mueble->delete();
        return redirect()->route('muebles.index')->with('success', 'Mueble eliminado exitosamente.');
    }
}