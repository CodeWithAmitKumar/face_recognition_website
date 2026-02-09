<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Common Login (Studio + Customer)
|--------------------------------------------------------------------------
*/

Route::get('/', [LoginController::class, 'showLogin'])->name('login');
Route::get('/login', [LoginController::class, 'showLogin']);
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// use App\Http\Controllers\Studio\StudioDashboardController;

// Route::middleware('studio.auth')->group(function () {
//     Route::get('/studio/dashboard', [StudioDashboardController::class, 'index'])
//         ->name('studio.dashboard');
// });
