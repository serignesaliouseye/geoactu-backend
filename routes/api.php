<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/ping-admin', fn () => response()->json(['message' => 'Accès admin OK']));
});

Route::middleware(['auth:sanctum', 'role:redacteur_en_chef,editeur'])->prefix('admin')->group(function () {
    Route::get('/ping-redaction', fn () => response()->json(['message' => 'Accès rédaction OK']));
});