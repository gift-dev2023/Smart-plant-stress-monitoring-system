<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\AlertController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/overview', [DashboardController::class, 'overview'])->name('dashboard.overview');
Route::get('/dashboard/statistics', [DashboardController::class, 'statistics'])->name('dashboard.statistics');

// Plants
Route::resource('plants', PlantController::class);
Route::get('/plants/{plant}/details', [PlantController::class, 'details'])->name('plants.details');
Route::get('/plants/{plant}/history', [PlantController::class, 'history'])->name('plants.history');

// Alerts
Route::resource('alerts', AlertController::class);
Route::post('/alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge'])->name('alerts.acknowledge');
Route::get('/alerts/unacknowledged', [AlertController::class, 'unacknowledged'])->name('alerts.unacknowledged');
