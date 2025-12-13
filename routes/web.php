<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HolaController;
use App\Http\Controllers\ArticlesController;


// ----------- PRACTICA 1: Página inicial -----------
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect()->route('dashboard');
});


// ----------- PRACTICA 2 -----------
Route::get('/hola', [HolaController::class, 'index']);
Route::get('/hola/{nombre}', [HolaController::class, 'show']);


// ----------- PRACTICA 3 -----------
// Route::get('/articles', [HolaController::class, 'articles']); // Vista estática


// ----------- PRACTICA 4 -----------
Route::get('/test', [ArticlesController::class, 'test']);


// ----------- PRACTICAS 5, 6, 7, 8, 9 y 10 -----------
// Todo lo que sea artículos debe estar protegido por login

Route::middleware(['auth'])->group(function () {

    // Listado de artículos (P5)
    Route::get('/articles', [ArticlesController::class, 'index'])
        ->name('articles.index');

    // Crear (P7)
    Route::get('/articles/create', [ArticlesController::class, 'create'])
        ->name('articles.create');

    // Guardar (P7)
    Route::post('/articles', [ArticlesController::class, 'store'])
        ->name('articles.store');

    // Detalle (P6)
    Route::get('/articles/{id}', [ArticlesController::class, 'show'])
        ->name('articles.show');

    // Eliminar (P8)
    Route::delete('/articles/{id}', [ArticlesController::class, 'destroy'])
        ->name('articles.destroy');

    // Editar (P10)
    Route::get('/articles/{id}/edit', [ArticlesController::class, 'edit'])
        ->name('articles.edit');

    // Actualizar (P10)
    Route::put('/articles/{id}', [ArticlesController::class, 'update'])
        ->name('articles.update');
});


// ----------- RUTAS DE AUTENTICACIÓN DE BREEZE -----------
require __DIR__.'/auth.php';


// ----------- DASHBOARD -----------
// Después del login → listado de artículos del usuario autenticado
Route::get('/dashboard', [ArticlesController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
