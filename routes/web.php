<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VueloController; // IA GEMINI


/*
// Cuando el usuario entra a http://localhost:8000/saludo
Route::get('/saludo', function () {
    return '¡Hola Ingenieros de la UPDS!';
});

// Apuntamos una ruta hacia nuestra nueva vista
Route::get('/inicio', function () {
    // Pasamos datos a la vista usando un Arreglo
    return view('inicio', [
        'usuario' => 'Estudiante'
    ]);
});
*/


// IA Gemini
// Esta es la nueva ruta
// Esta sola línea crea las 7 rutas (index, create, store, show, edit, update, destroy)
Route::resource('vuelos', VueloController::class);

// Ruta para entrar al dashboard
Route::get('/', [VueloController::class, 'dashboard'])->name('vuelos.dashboard');