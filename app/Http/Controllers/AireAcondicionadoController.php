<?php

namespace App\Http\Controllers;

use App\Models\AireAcondicionado;
use App\Models\Aula;
use Illuminate\Http\Request;

class AireAcondicionadoController extends Controller
{
    public function index()
    {
        $aires = AireAcondicionado::with('aula')->get();
        return view('aires.index', compact('aires')); // Usamos la vista 'aires.index'
    }

    public function create()
    {
        $aulas = Aula::all();
        return view('aires.create', compact('aulas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MarcaModelo' => 'required|string',
            'Estado' => 'required|string',
            'mantenimiento' => 'nullable|date',
            'aula_id' => 'required|exists:aulas,id|unique:aire_acondicionados', // 1:1
        ]);

        AireAcondicionado::create($request->all());

        return redirect()->route('aires.index')->with('success', 'Aire Acondicionado creado exitosamente.');
    }

    public function show(AireAcondicionado $aire) // Laravel usa la ruta 'aires'
    {
        return view('aires.show', compact('aire'));
    }

    public function edit(AireAcondicionado $aire)
    {
        $aulas = Aula::all();
        return view('aires.edit', compact('aire', 'aulas'));
    }

    public function update(Request $request, AireAcondicionado $aire)
    {
        $request->validate([
            'MarcaModelo' => 'required|string',
            'Estado' => 'required|string',
            'mantenimiento' => 'nullable|date',
            'aula_id' => 'required|exists:aulas,id|unique:aire_acondicionados,aula_id,' . $aire->id,
        ]);

        $aire->update($request->all());

        return redirect()->route('aires.index')->with('success', 'Aire Acondicionado actualizado exitosamente.');
    }

    public function destroy(AireAcondicionado $aire)
    {
        $aire->delete();
        return redirect()->route('aires.index')->with('success', 'Aire Acondicionado eliminado exitosamente.');
    }
}