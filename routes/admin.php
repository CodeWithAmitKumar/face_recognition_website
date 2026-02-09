<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\StudioController;
use App\Http\Controllers\Admin\EmailSettingController;

/*
|--------------------------------------------------------------------------
| Admin Authentication (Public)
|--------------------------------------------------------------------------
*/

Route::get('/admin', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware('admin') // ✅ FIXED HERE
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('admin.logout');

        /*
        |--------------------------------------------------------------------------
        | Studios Management
        |--------------------------------------------------------------------------
        */

        Route::get('/studios', [StudioController::class, 'index'])
            ->name('admin.studios.index');

        Route::get('/studios/create', [StudioController::class, 'create'])
            ->name('admin.studios.create');

        Route::post('/studios', [StudioController::class, 'store'])
            ->name('admin.studios.store');

        Route::get('/studios/{id}/edit', [StudioController::class, 'edit'])
            ->name('admin.studios.edit');

        Route::put('/studios/{id}', [StudioController::class, 'update'])
            ->name('admin.studios.update');

        Route::delete('/studios/{id}', [StudioController::class, 'destroy'])
            ->name('admin.studios.destroy');

        Route::get('/studios/{id}/albums', [StudioController::class, 'albums'])
            ->name('admin.studios.albums');

        // Toggle studio status (AJAX)
        Route::post('/studios/toggle-status', [StudioController::class, 'toggleStatus'])
            ->name('admin.studios.toggle');

        /*
        |--------------------------------------------------------------------------
        | Email Settings
        |--------------------------------------------------------------------------
        */

        Route::get('/email-settings', [EmailSettingController::class, 'index'])
            ->name('admin.email.settings');

        Route::post('/email-settings', [EmailSettingController::class, 'store'])
            ->name('admin.email.settings.save');
    });
