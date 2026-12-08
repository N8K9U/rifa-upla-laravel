<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\RifaWebController;

Route::get('/', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::get('/panel', [RifaWebController::class, 'panel'])->name('panel');
    
    Route::get('/rifa', [RifaWebController::class, 'rifa'])->name('rifa');
    Route::post('/rifa/reservar', [RifaWebController::class, 'reservarNumero'])->name('rifa.reservar');
    Route::post('/rifa/liberar', [RifaWebController::class, 'liberarNumeros'])->name('rifa.liberar');
    
    Route::get('/buscar', [RifaWebController::class, 'buscar'])->name('buscar');
    
    Route::get('/subir-comprobante', [RifaWebController::class, 'showSubir'])->name('subir');
    Route::post('/subir-comprobante', [RifaWebController::class, 'subirComprobante'])->name('subir.post');
    Route::get('/archivos', [RifaWebController::class, 'archivos'])->name('archivos');
    
    Route::post('/salir', [AuthWebController::class, 'logout'])->name('salir');
});