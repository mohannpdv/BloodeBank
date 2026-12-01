<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationTestController;
use App\Http\Controllers\BlodeTypeController;
use App\Http\Controllers\BlodeUnitController;
use App\Http\Controllers\PatientController;

// مسارات المصادقة (مفتوحة)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// المسارات المحمية بـ Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('donors', DonorController::class);
    Route::apiResource('donations', DonationController::class);
    Route::apiResource('donation-tests', DonationTestController::class);
    Route::apiResource('blode-types', BlodeTypeController::class);
    Route::apiResource('blode-units', BlodeUnitController::class);
    Route::apiResource('patients', PatientController::class);
});