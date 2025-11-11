<?php

namespace App\Http\Controllers;

use App\Models\HistorialUsoAireAcondicionado;
use Illuminate\Http\Request;

class HistorialUsoAireAcondicionadoController extends Controller
{
    public function index()
    {
        $historiales = HistorialUsoAireAcondicionado::with('aireAcondicionado')
            ->latest()
            ->paginate(50);
        return view('historial-aires.index', compact('historiales'));
    }

    public function create()
    {
        return redirect()->route('historial-aires.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('historial-aires.index');
    }

    public function show(HistorialUsoAireAcondicionado $historialAire)
    {
        return view('historial-aires.show', compact('historialAire'));
    }

    public function edit(HistorialUsoAireAcondicionado $historialAire)
    {
        return redirect()->route('historial-aires.index');
    }

    public function update(Request $request, HistorialUsoAireAcondicionado $historialAire)
    {
        return redirect()->route('historial-aires.index');
    }

    public function destroy(HistorialUsoAireAcondicionado $historialAire)
    {
        $historialAire->delete();
        return redirect()->route('historial-aires.index')->with('success', 'Registro de historial eliminado.');
    }
}