<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Public\ArticleController;
use App\Http\Controllers\Api\Public\CategoryController;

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
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/featured', [ArticleController::class, 'featured']);
    Route::get('/articles/popular', [ArticleController::class, 'popular']);
    Route::get('/articles/search', [ArticleController::class, 'search']);
    Route::get('/articles/{slug}', [ArticleController::class, 'show']);
});