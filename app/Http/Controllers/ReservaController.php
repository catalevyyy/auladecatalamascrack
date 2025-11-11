<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Aula;
use App\Models\Materia;
use App\Models\Horario;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['aula', 'materia', 'horario'])->get();
        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $aulas = Aula::all();
        $materias = Materia::all();
        $horarios = Horario::all();
        return view('reservas.create', compact('aulas', 'materias', 'horarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'HoraInicio' => 'required|date_format:H:i',
            'HoraFin' => 'required|date_format:H:i|after:HoraInicio',
            'tipoOrigen' => 'required|string',
            'aula_id' => 'required|exists:aulas,id',
            'materia_id' => 'required|exists:materias,id',
            'horario_id' => 'nullable|exists:horarios,id',
        ]);

        Reserva::create($request->all());

        return redirect()->route('reservas.index')->with('success', 'Reserva creada exitosamente.');
    }

    public function show(Reserva $reserva)
    {
        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        $aulas = Aula::all();
        $materias = Materia::all();
        $horarios = Horario::all();
        return view('reservas.edit', compact('reserva', 'aulas', 'materias', 'horarios'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $request->validate([
            'fecha' => 'required|date',
            'HoraInicio' => 'required|date_format:H:i',
            'HoraFin' => 'required|date_format:H:i|after:HoraInicio',
            'tipoOrigen' => 'required|string',
            'aula_id' => 'required|exists:aulas,id',
            'materia_id' => 'required|exists:materias,id',
            'horario_id' => 'nullable|exists:horarios,id',
        ]);

        $reserva->update($request->all());

        return redirect()->route('reservas.index')->with('success', 'Reserva actualizada exitosamente.');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();
        return redirect()->route('reservas.index')->with('success', 'Reserva eliminada exitosamente.');
    }
}