<?php

use App\Http\Controllers\Api\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Api\Admin\ArticleWorkflowController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Public\ArticleController;
use App\Http\Controllers\Api\Public\CategoryController;
use Illuminate\Support\Facades\Route;

// Authentification
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// API publique
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/featured', [ArticleController::class, 'featured']);
    Route::get('/articles/popular', [ArticleController::class, 'popular']);
    Route::get('/articles/search', [ArticleController::class, 'search']);
    Route::get('/articles/{slug}', [ArticleController::class, 'show']);
});

// API admin (articles)
Route::middleware(['auth:sanctum', 'role:redacteur_en_chef,editeur,journaliste'])
    ->prefix('admin')
    ->group(function () {
        // CRUD
        Route::get('/articles', [AdminArticleController::class, 'index']);
        Route::post('/articles', [AdminArticleController::class, 'store']);
        Route::get('/articles/{article}', [AdminArticleController::class, 'show']);
        Route::match(['put', 'patch'], '/articles/{article}', [AdminArticleController::class, 'update']);
        Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy']);
        Route::post('/articles/{id}/restore', [AdminArticleController::class, 'restore']);
        Route::delete('/articles/{id}/force', [AdminArticleController::class, 'forceDelete']);

        // Workflow
        Route::post('/articles/{article}/submit', [ArticleWorkflowController::class, 'submit']);
        Route::post('/articles/{article}/start-review', [ArticleWorkflowController::class, 'startReview']);
        Route::post('/articles/{article}/approve', [ArticleWorkflowController::class, 'approve']);
        Route::post('/articles/{article}/reject', [ArticleWorkflowController::class, 'reject']);
        Route::post('/articles/{article}/publish', [ArticleWorkflowController::class, 'publish']);
        Route::post('/articles/{article}/archive', [ArticleWorkflowController::class, 'archive']);
    });