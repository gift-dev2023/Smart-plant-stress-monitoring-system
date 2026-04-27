<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\SensorDataController;
use App\Http\Controllers\API\PlantController;
use App\Http\Controllers\API\AlertController;
use App\Http\Controllers\API\DashboardController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Plants
Route::apiResource('plants', PlantController::class);
Route::get('plants/{plant}/latest-data', [PlantController::class, 'latestData']);
Route::get('plants/{plant}/history', [PlantController::class, 'history']);

// Sensor Data
Route::apiResource('sensor-data', SensorDataController::class);
Route::post('sensor-data/batch', [SensorDataController::class, 'storeBatch']);
Route::get('sensor-data/latest', [SensorDataController::class, 'latest']);
Route::get('sensor-data/recent', [SensorDataController::class, 'recent']);

// Alerts
Route::apiResource('alerts', AlertController::class);
Route::post('alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge']);
Route::get('alerts/unacknowledged', [AlertController::class, 'unacknowledged']);

// Dashboard
Route::get('dashboard/overview', [DashboardController::class, 'overview']);
Route::get('dashboard/real-time', [DashboardController::class, 'realTime']);
Route::get('dashboard/statistics', [DashboardController::class, 'statistics']);
