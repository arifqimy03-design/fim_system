<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Change the '/' route to use your DashboardController
Route::get('/', [DashboardController::class, 'index']);