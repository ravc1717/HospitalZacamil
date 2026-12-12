<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\EmergenciaController;

Route::get('/', function () {
    return redirect('/mapa');
});

Route::get('/mapa', [MapaController::class, 'index']);

Route::any('/emergencia', [EmergenciaController::class, 'guardar']);

Route::get(
    '/historial-emergencias',
    [EmergenciaController::class, 'historial']
);