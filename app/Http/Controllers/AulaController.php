<?php

namespace App\Http\Controllers;

use App\Models\Aula; // 1. Importar el Modelo
use Illuminate\Http\Request;

class AulaController extends Controller
{
    /**
     * Muestra una lista de todas las aulas.
     */
    public function index()
    {
        $aulas = Aula::all(); // Busca todas las aulas
        // Retorna a una vista que AÚN NO HEMOS CREADO
        return view('aulas.index', compact('aulas'));
    }

    /**
     * Muestra el formulario para crear un aula nueva.
     */
    public function create()
    {
        // Solo muestra la vista del formulario de creación
        return view('aulas.create');
    }

    /**
     * Guarda la nueva aula en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos del formulario
        $request->validate([
            'Nombre' => 'required|string|max:255|unique:aulas',
            'Ubicacion' => 'required|string|max:255',
            'Capacidad' => 'required|integer|min:1',
        ]);

        // 2. Crear el Aula si la validación pasa
        Aula::create($request->all());

        // 3. Redirigir de vuelta al listado
        return redirect()->route('aulas.index')->with('success', 'Aula creada exitosamente.');
    }

    /**
     * Muestra los detalles de un aula específica.
     */
    public function show(Aula $aula)
    {
        // Laravel automáticamente busca el Aula por su ID
        return view('aulas.show', compact('aula'));
    }

    /**
     * Muestra el formulario para editar un aula.
     */
    public function edit(Aula $aula)
    {
        // Pasa el aula que queremos editar a la vista
        return view('aulas.edit', compact('aula'));
    }

    /**
     * Actualiza el aula en la base de datos.
     */
    public function update(Request $request, Aula $aula)
    {
        // 1. Validar los datos
        $request->validate([
            'Nombre' => 'required|string|max:255|unique:aulas,Nombre,' . $aula->id,
            'Ubicacion' => 'required|string|max:255',
            'Capacidad' => 'required|integer|min:1',
        ]);

        // 2. Actualizar el aula
        $aula->update($request->all());

        // 3. Redirigir
        return redirect()->route('aulas.index')->with('success', 'Aula actualizada exitosamente.');
    }

    /**
     * Elimina el aula de la base de datos.
     */
    public function destroy(Aula $aula)
    {
        $aula->delete();
        return redirect()->route('aulas.index')->with('success', 'Aula eliminada exitosamente.');
    }
}