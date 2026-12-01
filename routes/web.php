<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\DetalleFacturaController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::resource('productos', ProductoController::class);
Route::resource('clientes', ClienteController::class);
Route::resource('facturas', FacturaController::class);
Route::resource('detallefacturas', DetalleFacturaController::class);
