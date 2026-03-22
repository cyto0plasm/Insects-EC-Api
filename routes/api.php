<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;

Route::prefix('admin')->group(function () {

    Route::post('/register', [AdminAuthController::class, 'register']);
    Route::post('/login', [AdminAuthController::class, 'login']);

    // Use the admin guard here
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::get('/me', [AdminAuthController::class, 'me'])->name('admin.me');

        Route::prefix('categories')->group(function () {
            Route::get('/',          [CategoryController::class, 'index']);
            Route::get('/flat',      [CategoryController::class, 'flat']);  // dropdown helper
            Route::post('/',         [CategoryController::class, 'store']);
            Route::get('/{category}',[CategoryController::class, 'show']);
            Route::patch('/{category}',[CategoryController::class, 'update']);
            Route::delete('/{category}',[CategoryController::class, 'destroy']);
        });

        Route::prefix('products')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('admin.products.index');
            Route::post('/', [ProductController::class, 'store'])->name('admin.products.store');
            Route::get('/{product}', [ProductController::class, 'show'])->name('admin.products.show');
            Route::patch('/{product}', [ProductController::class, 'update'])->name('admin.products.update');
            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
        });

    });

});
