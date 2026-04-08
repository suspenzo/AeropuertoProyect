<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VueloController; // IA GEMINI
use App\Http\Controllers\AerolineaController;
use App\Http\Controllers\PasajeroController;
use App\Http\Controllers\DashboardController;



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
Route::get('/', function () {
    return view('welcome'); // <--- Esto debe coincidir con welcome.blade.php
});

// IA Gemini
// Esta es la nueva ruta
// Esta sola línea crea las 7 rutas (index, create, store, show, edit, update, destroy)
/*Route::get('/vuelos-papelera', [App\Http\Controllers\VueloController::class, 'papelera'])->name('vuelos.papelera');
Route::post('/vuelos/{id}/restaurar', [App\Http\Controllers\VueloController::class, 'restaurar'])->name('vuelos.restaurar');
Route::resource('vuelos', VueloController::class);




Route::resource('aerolineas', AerolineaController::class);



Route::get('/pasajeros-papelera', [App\Http\Controllers\PasajeroController::class, 'papelera'])->name('pasajeros.papelera');
Route::post('/pasajeros/{id}/restaurar', [App\Http\Controllers\PasajeroController::class, 'restaurar'])->name('pasajeros.restaurar');
Route::resource('pasajeros', PasajeroController::class);




// Ruta para entrar al dashboard
Route::get('/vuelos.dashboard', [VueloController::class, 'dashboard'])->name('vuelos.dashboard');
//Index por defecto
//Dashboard en el inicio*/
Route::get('/dashboard', [DashboardController::class, 'index'])->name('layouts.dashboard');

Route::get('/{any}', function () {
    return view('welcome'); // O la vista donde cargues tu app.js
})->where('any', '.*');