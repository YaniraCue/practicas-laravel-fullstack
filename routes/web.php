<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HolaController;
use App\Http\Controllers\ArticlesController;

Route::get('/', function () {
    return view('welcome');
});

// -------- PRACTICA 2 --------
Route::get('/hola', [HolaController::class, 'index']);
Route::get('/hola/{nombre}', [HolaController::class, 'show']);

// -------- PRACTICA 3 --------
// Route::get('/articles', [HolaController::class, 'articles']); // Vista estática de artículos (actividad 3)

// -------- PRACTICA 4 --------
Route::get('/test', [ArticlesController::class, 'test']); // Consultas con Eloquent

// -------- PRACTICA 5: listado de artículos --------
Route::get('/articles', [ArticlesController::class, 'index'])->name('articles.index');

// -------- PRACTICA 6: detalle de artículo --------
Route::get('/articles/{id}', [ArticlesController::class, 'show'])->name('articles.show');

// -------- PRACTICA 7: Alta de nuevos articulos --------

// Formulario de creación
Route::get('/articles/create', [ArticlesController::class, 'create'])
    ->name('articles.create');

// Guardar artículo (POST)
Route::post('/articles', [ArticlesController::class, 'store'])
    ->name('articles.store');