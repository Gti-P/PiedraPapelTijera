<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
Route::get('/', function () { return view('welcome'); });
// Rutas del juego:
Route::get('/lol', [GameController::class, 'index'])->name('ppt.index');
Route::post('/lol', [GameController::class, 'play'])->name('ppt.play');
