<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductControllerOrm;
use App\Http\Controllers\Api\EmployeesController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/user', function (Request $request) {
        return $request->user();

    });

    Route::apiResource('products', ProductController::class);
    Route::apiResource('employees', EmployeesController::class);
    Route::apiResource('qproducts', ProductControllerOrm::class);
    
});

