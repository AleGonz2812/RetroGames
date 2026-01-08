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


use App\Http\Controllers\GameController;

Route::get('/', function () {
    return view('welcome');
});

// Ruta para la lista de juegos
Route::get('/games', [GameController::class, 'index'])->name('games.index');

// Ruta para el detalle de un juego
Route::get('/games/{id}', [GameController::class, 'show'])->name('games.show');
