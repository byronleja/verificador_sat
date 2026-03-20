<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NitTokenController;

// Landing (pantalla inicial con el botón)
Route::get('/', [NitTokenController::class, 'landing'])->name('landing');

// Acción del botón de landing: genera token y redirige a /verificador
Route::post('/start-token', [NitTokenController::class, 'startToken'])->name('landing.start');

// Formulario de NITs (verificador)
Route::get('/verificador', [NitTokenController::class, 'create'])->name('verificador.create');
Route::post('/verificador', [NitTokenController::class, 'store'])->name('verificador.store');
