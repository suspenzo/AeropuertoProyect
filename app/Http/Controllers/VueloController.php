<?php

namespace App\Http\Controllers;
use App\Models\Vuelo;
use Illuminate\Http\Request;

class VueloController extends Controller
{
    
    //// Creamos un método para mostrar la pantalla principal
    public function index(Request $request)
    {
        // Capturamos el texto que viene del buscador
    $buscar = $request->query('buscar');

    // Por esto (Carga ansiosa o Eager Loading):
    $vuelos = Vuelo::with('aerolinea')->get();

    // Retornamos la vista pasando también el texto buscado para que no se borre del input
    return view('vuelos.index', compact('vuelos', 'buscar'));
    }
    
    // 2. Muestra el formulario para crear un vuelo
    public function create() {
        // Traemos todas las aerolíneas de la base de datos
        $aerolineas = \App\Models\Aerolinea::all(); 
    
        // Se las pasamos a la vista de vuelos
        return view('vuelos.create', compact('aerolineas')); 
    }

    // 3. Recibe los datos del formulario y los guarda en la BD
    public function store(Request $request) {
        // 1. Validamos los datos (Si algo falta, Laravel nos avisa automáticamente)
    $request->validate([
        'codigo_vuelo' => 'required|unique:vuelos|max:10',
        'aerolinea_id' => 'required|exists:aerolineas,id', // Valida que el ID exista en la tabla aerolineas
        'origen' => 'required|string|max:50',
        'destino' => 'required|string|max:50',
        'asientos_disponibles' => 'required|integer|min:1',
        'precio' => 'required|numeric|min:0',
    ]);

    // 2. Creamos el vuelo en la base de datos
    // Esto funciona gracias al $fillable que configuramos en el Modelo Vuelo
    Vuelo::create($request->all());

    // 3. Redirigimos a la tabla con un mensaje de éxito
    return redirect()->route('vuelos.index')->with('success', '¡Vuelo registrado con éxito!');
    }

    // 4. Muestra detalles de un solo vuelo
    public function show(string $id) {
        $vuelo = Vuelo::findOrFail($id);
        return view('vuelos.show', compact('vuelo'));
    }

    // 5. Elimina un vuelo de la base de datos
    public function destroy(string $id) {
        // 1. Buscamos el vuelo por su ID (si no existe, lanza un error 404 automático)
        $vuelo = Vuelo::findOrFail($id);

        // 2. Lo eliminamos de la base de datos
        $vuelo->delete();

        // 3. Volvemos a la tabla con un mensaje de éxito
        return redirect()->route('vuelos.index')->with('success', '¡Vuelo eliminado correctamente!');
    }

    // 1. Muestra el formulario pre-llenado con los datos del vuelo
    public function edit(string $id)
    {
        $vuelo = Vuelo::findOrFail($id); // Buscamos el vuelo que queremos editar
        return view('vuelos.edit', compact('vuelo')); // Pasamos el vuelo a la vista
    }

    // 2. Recibe los datos modificados y los guarda
    public function update(Request $request, string $id)
    {
        // Validamos igual que al crear, pero con un "truco" profesional en el código de vuelo
        $request->validate([
            // El truco: le decimos que ignore el ID actual para que no lance error de "código duplicado" si no cambiaste el código
            'codigo_vuelo' => 'required|max:10|unique:vuelos,codigo_vuelo,' . $id,
            'origen' => 'required|string|max:50',
            'destino' => 'required|string|max:50',
            'asientos_disponibles' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
        ]);

        $vuelo = Vuelo::findOrFail($id);
        $vuelo->update($request->all()); // Actualizamos los datos

        return redirect()->route('vuelos.index')->with('success', '¡Vuelo actualizado correctamente!');
    }

    // Función para ver la papelera
    public function papelera()
    {
        // onlyTrashed() trae SOLO los borrados lógicamente
        $vuelosBorrados = Vuelo::with('aerolinea')->onlyTrashed()->get();
        return view('vuelos.papelera', compact('vuelosBorrados'));
    }

    //restaurar datos
    public function restaurar($id) {
    // Debemos obligar a Laravel a buscar también en los borrados
        $vuelo = Vuelo::withTrashed()->findOrFail($id);
    
        $vuelo->restore(); // ¡Resucitado y visible en la app nuevamente!
    
        return redirect()->route('vuelos.index')->with('success', '¡Vuelo restaurado con éxito!');;
    }

    // DASHBOARD
    public function dashboard()
    {
    // 1. Estadísticas básicas (KPIs)
        $totalVuelos = Vuelo::count();
        $precioPromedio = Vuelo::avg('precio');
        $asientosTotales = Vuelo::sum('asientos_disponibles');

    // 2. Datos para el Gráfico (Vuelos por Origen)
    // Agrupamos por origen y contamos cuántos hay de cada uno
        $datosGrafico = Vuelo::select('destino', \DB::raw('AVG(precio) as promedio'))
            ->groupBy('destino')
            ->get();

        return view('vuelos.dashboard', compact('totalVuelos', 'precioPromedio', 'asientosTotales', 'datosGrafico'));
    }

}
