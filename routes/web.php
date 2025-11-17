<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

// RUTA DE PRUEBA
Route::get('/test', function() {
    return "Ruta funcionando";
});

// RUTA DE PRODUCTOS
Route::get('/productos', [ProductoController::class, 'index']);