<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TokenController;
use Illuminate\Support\Facades\Route;

// Ruta para login
Route::post('/login', [AuthController::class, 'login']);

// Ruta para validar token (protegida)
Route::middleware('auth:sanctum')->get('/validate-token', [TokenController::class, 'validateToken']);
