<?php

namespace App\Http\Controllers;

use App\Models\Aerolinea;
use Illuminate\Http\Request;

class AerolineaController extends Controller
{
    // 1. Mostrar la lista de aerolíneas
    public function index()
    {
        $aerolineas = Aerolinea::all(); // Trae todas las aerolíneas de la BD
        return view('aerolineas.index', compact('aerolineas')); // Las envía a la vista
    }

    // 2. Mostrar el formulario para crear una nueva
    public function create()
    {
        return view('aerolineas.create');
    }

    // 3. Guardar la nueva aerolínea en la base de datos
    public function store(Request $request)
    {
        // Validación de seguridad (Punto clave para el docente)
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo_iata' => 'required|string|max:10|unique:aerolineas',
        ]);

        Aerolinea::create($request->all()); // Guarda en la BD

        return redirect()->route('aerolineas.index')->with('success', 'Aerolínea registrada con éxito.');
    }

    // 4. Mostrar una aerolínea específica (Por ahora no lo usaremos mucho, pero lo dejamos listo)
    public function show(Aerolinea $aerolinea)
    {
        return view('aerolineas.show', compact('aerolinea'));
    }

    // 5. Mostrar el formulario para editar
    public function edit(Aerolinea $aerolinea)
    {
        return view('aerolineas.edit', compact('aerolinea'));
    }

    // 6. Actualizar los datos en la base de datos
    public function update(Request $request, Aerolinea $aerolinea)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo_iata' => 'required|string|max:10|unique:aerolineas,codigo_iata,' . $aerolinea->id,
        ]);

        $aerolinea->update($request->all()); // Actualiza los datos

        return redirect()->route('aerolineas.index')->with('success', 'Aerolínea actualizada correctamente.');
    }

    // 7. Eliminar la aerolínea
    public function destroy(Aerolinea $aerolinea)
    {
        $aerolinea->delete(); // La borra de la BD

        return redirect()->route('aerolineas.index')->with('success', 'Aerolínea eliminada.');
    }
}
