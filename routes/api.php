<?php

use App\Http\Controllers\Api\VueloController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PasajeroController;
use App\Http\Controllers\Api\AerolineaController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\NaveController;
use App\Http\Controllers\Api\RutaController;
use App\Http\Controllers\Api\DashboardController;

// Laravel le pondrá el prefijo /api automáticamente
//Route::get('/vuelos', [VueloController::class, 'index']);

//Route::get('/vuelos', function(){return response()->json(['mensaje'=> 'hola vuelos']);});

// Ruta para el resumen del dashboard
Route::get('dashboard/stats', [DashboardController::class, 'getStats']);

Route::delete('/vuelos/{id}', [VueloController::class, 'destroy']);
Route::post('/vuelos', [VueloController::class, 'store']);
Route::put('/vuelos/{id}', [VueloController::class, 'update']);

Route::apiResource('vuelos', VueloController::class);
Route::apiResource('pasajeros', PasajeroController::class);
Route::apiResource('aerolineas', AerolineaController::class);

Route::patch('reservas/{id}/restore', [ReservaController::class, 'restore']);
Route::apiResource('reservas', ReservaController::class);

Route::apiResource('naves', NaveController::class);
Route::apiResource('rutas', RutaController::class);