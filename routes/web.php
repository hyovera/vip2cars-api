<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/* Route::get('/', function () {
    return view('welcome');
}); */


Route::get('/vehiculos-vista', function () {
    return view('vehiculos'); // busca en resources/views/vehiculos.blade.php
});


Route::get('/vehiculos/create', function () {
    return view('create'); // formulario para crear vehículo
});

Route::get('/vehiculos/edit/{id}', function ($id) {
    return view('edit', compact('id'));
});


