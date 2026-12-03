<?php

use App\Http\Controllers\Api\ArticuloController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\FacturaController;
use Illuminate\Support\Facades\Route;

/*
| API REST del sistema (prefijo /api). Autenticación con token Bearer (Sanctum).
*/

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('api.login');

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('me', [AuthController::class, 'me'])->name('me');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::apiResource('articulos', ArticuloController::class);
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('facturas', FacturaController::class)->only(['index', 'store', 'show']);
});
