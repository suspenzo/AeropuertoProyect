<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Http\Request;

class PasajeroController extends Controller
{
    public function index()
    {
        $pasajeros = Pasajero::all();
        return view('pasajeros.index', compact('pasajeros'));
    }

    public function create()
    {
        return view('pasajeros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'dni_pasaporte' => 'required|string|max:50|unique:pasajeros',
            'email' => 'nullable|email|max:255', // nullable significa que no es obligatorio
        ]);

        Pasajero::create($request->all());

        return redirect()->route('pasajeros.index')->with('success', 'Pasajero registrado con éxito.');
    }

    public function show(Pasajero $pasajero)
    {
        return view('pasajeros.show', compact('pasajero'));
    }

    public function edit(Pasajero $pasajero)
    {
        return view('pasajeros.edit', compact('pasajero'));
    }

    public function update(Request $request, Pasajero $pasajero)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'dni_pasaporte' => 'required|string|max:50|unique:pasajeros,dni_pasaporte,' . $pasajero->id,
            'email' => 'nullable|email|max:255',
        ]);

        $pasajero->update($request->all());

        return redirect()->route('pasajeros.index')->with('success', 'Datos del pasajero actualizados.');
    }

    public function destroy(Pasajero $pasajero)
    {
        $pasajero->delete();

        return redirect()->route('pasajeros.index')->with('success', 'Pasajero eliminado del sistema.');
    }
}
