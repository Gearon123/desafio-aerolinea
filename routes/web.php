<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VueloController;

/*
|--------------------------------------------------------------------------
| Web Routes (Rutas del sistema)
|--------------------------------------------------------------------------
| Aquí registramos las URLs de nuestra aplicación.
*/

// Cuando el usuario entra a la ruta raíz ('/'), lo redirigimos automáticamente a la pantalla de vuelos.
Route::get('/', function () {
    return redirect()->route('vuelos.index');
});

// Route::resource es una función mágica de Laravel.
// Con esta sola línea, Laravel crea automáticamente las 7 rutas necesarias para un CRUD completo:
// (index, create, store, show, edit, update, destroy) y las conecta con 'VueloController'.
Route::resource('vuelos', VueloController::class);