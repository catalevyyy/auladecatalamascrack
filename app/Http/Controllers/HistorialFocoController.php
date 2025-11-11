<?php

namespace App\Http\Controllers;

use App\Models\HistorialFoco;
use Illuminate\Http\Request;

class HistorialFocoController extends Controller
{
    public function index()
    {
        $historiales = HistorialFoco::with('foco')->latest()->paginate(50); // Muestra los últimos 50
        return view('historial-focos.index', compact('historiales'));
    }

    // Los métodos Create y Store no se usan, el sistema los crea
    public function create()
    {
        return redirect()->route('historial-focos.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('historial-focos.index');
    }

    public function show(HistorialFoco $historialFoco)
    {
        return view('historial-focos.show', compact('historialFoco'));
    }

    // Los métodos Edit y Update no se usan
    public function edit(HistorialFoco $historialFoco)
    {
        return redirect()->route('historial-focos.index');
    }

    public function update(Request $request, HistorialFoco $historialFoco)
    {
        return redirect()->route('historial-focos.index');
    }

    public function destroy(HistorialFoco $historialFoco)
    {
        $historialFoco->delete();
        return redirect()->route('historial-focos.index')->with('success', 'Registro de historial eliminado.');
    }
}