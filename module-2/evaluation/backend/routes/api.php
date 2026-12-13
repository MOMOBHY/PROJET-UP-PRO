<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::middleware('role:etudiant')->prefix('etudiant')->group(function () {
        Route::get('/ping', fn () => response()->json(['message' => 'Espace étudiant']));
    });

    Route::middleware('role:rup')->prefix('rup')->group(function () {
        Route::get('/ping', fn () => response()->json(['message' => 'Espace RUP']));
    });
});