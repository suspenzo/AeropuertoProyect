<?php

namespace App\Http\Controllers;

use App\Models\Vuelo;
use App\Models\Aerolinea;
use App\Models\Pasajero;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Contamos los registros de cada tabla
        $totalVuelos = Vuelo::count();
        $totalAerolineas = Aerolinea::count();
        $totalPasajeros = Pasajero::count();

        // Enviamos los totales a la vista
        return view('layouts.dashboard', compact('totalVuelos', 'totalAerolineas', 'totalPasajeros'));
    }
}
