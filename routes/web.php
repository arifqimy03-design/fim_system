<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/maintenance-toggle', [DashboardController::class, 'toggleMaintenance'])->name('maintenance.toggle');