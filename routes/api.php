<?php

use App\Http\Controllers\Api\VueloController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PasajeroController;
use App\Http\Controllers\Api\AerolineaController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\NaveController;
use App\Http\Controllers\Api\RutaController;

// Laravel le pondrá el prefijo /api automáticamente
//Route::get('/vuelos', [VueloController::class, 'index']);

//Route::get('/vuelos', function(){return response()->json(['mensaje'=> 'hola vuelos']);});

Route::apiResource('vuelos', VueloController::class);
Route::apiResource('pasajeros', PasajeroController::class);
Route::apiResource('aerolineas', AerolineaController::class);

Route::patch('reservas/{id}/restore', [ReservaController::class, 'restore']);
Route::apiResource('reservas', ReservaController::class);

Route::apiResource('naves', NaveController::class);
Route::apiResource('rutas', RutaController::class);