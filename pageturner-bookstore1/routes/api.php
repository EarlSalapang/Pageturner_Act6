<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookApiController;

// Public API routes - 30 req/min
Route::middleware(['throttle:public'])->group(function () {
    Route::get('/books', [BookApiController::class, 'index']);
    Route::get('/books/{book}', [BookApiController::class, 'show']);
    Route::get('/categories', [BookApiController::class, 'categories']);
});

// Authenticated API routes - 60 req/min
Route::middleware(['auth:sanctum', 'throttle:standard'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::post('/orders', [BookApiController::class, 'createOrder']);
    Route::get('/my-orders', [BookApiController::class, 'myOrders']);
});

// Admin API routes - 1000 req/min
Route::middleware(['auth:sanctum', 'throttle:premium'])->prefix('admin')->group(function () {
    Route::post('/books', [BookApiController::class, 'store']);
    Route::put('/books/{book}', [BookApiController::class, 'update']);
    Route::delete('/books/{book}', [BookApiController::class, 'destroy']);
});