<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EquipmentController;
use App\Http\Controllers\Api\LoanController;

Route::post('/login', [\App\Http\Controllers\AuthController::class, 'apiLogin']);

Route::middleware('auth:sanctum')->group(function () {

    // Data pengguna yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // API CRUD Katalog
    Route::get('/katalog', [EquipmentController::class, 'index']);
    Route::post('/katalog', [EquipmentController::class, 'store']);
    Route::get('/katalog/{id}', [EquipmentController::class, 'show']);
    Route::put('/katalog/{id}', [EquipmentController::class, 'update']);
    Route::delete('/katalog/{id}', [EquipmentController::class, 'destroy']);

    // API Peminjaman
    Route::post('/peminjaman', [LoanController::class, 'store']);

});