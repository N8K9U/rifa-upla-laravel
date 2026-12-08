<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PremioController;

// Ruta pública para obtener el token JWT
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas por middleware JWT (auth:api)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/participantes', [ParticipanteController::class, 'index']);
    Route::post('/participantes', [ParticipanteController::class, 'store']);
    Route::put('/participantes/{id}', [ParticipanteController::class, 'update']);
    Route::delete('/participantes/{id}', [ParticipanteController::class, 'destroy']);
    
    Route::get('/premios', [PremioController::class, 'index']);
});