<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Customer\CustomerAlbumController;


/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::prefix('customer')
    ->middleware(['customer'])
    ->name('customer.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | View Album & Photos
        |--------------------------------------------------------------------------
        */
        Route::get('/album/{album}', [CustomerAlbumController::class, 'view'])
            ->name('album.view');

        Route::post('/album/{album}/select', [CustomerAlbumController::class, 'addSelection'])
            ->name('album.select');

        Route::post('/album/{album}/submit', [CustomerAlbumController::class, 'submitFinal'])
            ->name('album.submit');

        /*
        |--------------------------------------------------------------------------
        | Profile
        |--------------------------------------------------------------------------
        */
        Route::get('/profile', [CustomerProfileController::class, 'index'])
            ->name('profile');

        Route::post('/profile/password', [CustomerProfileController::class, 'changePassword'])
            ->name('profile.password');

        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */
        Route::post('/logout', function () {
            session()->forget('customer_id');
            return redirect('/login')->with('success', 'Logged out successfully');
        })->name('logout');

    });
