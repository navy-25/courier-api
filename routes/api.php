<?php

use App\Http\Controllers\Api\CourierController;
use Illuminate\Support\Facades\Route;

Route::apiResource('couriers', CourierController::class);

// Detail route definition for better understanding of the API Resources endpoints
// Route::prefix('couriers')->group(function () {
//     Route::get('/', [CourierController::class, 'index']);
//     Route::post('/', [CourierController::class, 'store']);
//     Route::get('/{courier}', [CourierController::class, 'show']);
//     Route::put('/{courier}', [CourierController::class, 'update']);
//     Route::patch('/{courier}', [CourierController::class, 'update']);
//     Route::delete('/{courier}', [CourierController::class, 'destroy']);
// });
