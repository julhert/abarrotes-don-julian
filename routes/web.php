<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

// Redirigir la página principal a la lista de productos
Route::get('/', function () {
    return redirect()->route('productos.index');
});

// Rutas del CRUD (esto crea automáticamente todas las rutas: /productos, /productos/create, etc.)
Route::resource('productos', ProductoController::class);