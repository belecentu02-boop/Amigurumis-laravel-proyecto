<?php

use Illuminate\Support\Facades\Route;

// 1. Ruta para la pestaña Amigurumis (Página de inicio)
Route::get('/', function () {
    return view('index'); // Llama a resources/views/index.blade.php
})->name('amigurumis.index');

Route::get('/amigurumis/nuevo', function () {
    return view('create');
})->name('amigurumis.create');

Route::get('/amigurumis/editar', function () {
    return view('edit');
})->name('amigurumis.edit');

// 2. Ruta para la pestaña Materiales
Route::get('/materiales', function () {
    return view('materiales'); // Llama a resources/views/materiales.blade.php
})->name('materiales.index');

Route::get('/materiales/nuevo', function () {
    return view('materiales_create');
})->name('materiales.create');

Route::get('/materiales/editar', function () {
    return view('materiales_edit');
})->name('materiales.edit');

// 3. Ruta para la pestaña Ventas
Route::get('/ventas', function () {
    return view('ventas'); // Llama a resources/views/ventas.blade.php
})->name('ventas.index');

Route::get('/ventas/nueva', function () {
    return view('ventas_create');
})->name('ventas.create');

Route::get('/ventas/editar', function () {
    return view('ventas_edit');
})->name('ventas.edit');