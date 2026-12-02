<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

require __DIR__ . '/api/product.php';

// Route::prefix('products')->controller(ProductController::class)->group(function () {
//     Route::get('', [ProductController::class, 'index']);
//     Route::get('/{id}', [ProductController::class, 'show']);
//     Route::post('', [ProductController::class, 'store']);
//     Route::put('/{id}', [ProductController::class, 'update']);
//     Route::delete('/{id}', [ProductController::class, 'destroy']);
// });
