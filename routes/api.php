<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\SolicitudController;
use App\Http\Controllers\Api\OrdenController;
use App\Http\Controllers\Api\EtapaController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\ProduccionController;

use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    Route::get('/dashboard-stats', [DashboardController::class, 'index']);

    Route::apiResource('solicitudes', SolicitudController::class);
    Route::apiResource('ordenes', OrdenController::class);
    Route::apiResource('etapas', EtapaController::class);
    Route::apiResource('usuarios', UsuarioController::class);
    Route::apiResource('produccion', ProduccionController::class);
});

