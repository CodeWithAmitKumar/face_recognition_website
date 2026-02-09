<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Studio Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Studio\StudioDashboardController;
use App\Http\Controllers\Studio\CustomerManageController;
use App\Http\Controllers\Studio\StudioProfileController;
use App\Http\Controllers\Studio\AlbumController;
use App\Http\Controllers\Studio\StudioAlbumController;
use App\Http\Controllers\Studio\StudioCustomerSelectionController;


/*
|--------------------------------------------------------------------------
| Studio Routes
|--------------------------------------------------------------------------
*/
Route::prefix('studio')
    ->middleware(['studio'])
    ->name('studio.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [StudioDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */
        Route::get('/customers', [CustomerManageController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/create', [CustomerManageController::class, 'create'])
            ->name('customers.create');

        Route::post('/customers', [CustomerManageController::class, 'store'])
            ->name('customers.store');

        Route::get('/customers/{id}/edit', [CustomerManageController::class, 'edit'])
            ->name('customers.edit');

        Route::put('/customers/{id}', [CustomerManageController::class, 'update'])
            ->name('customers.update');

        Route::delete('/customers/{id}', [CustomerManageController::class, 'destroy'])
            ->name('customers.destroy');

        /*
        |--------------------------------------------------------------------------
        | Studio Profile
        |--------------------------------------------------------------------------
        */
        Route::get('/profile', [StudioProfileController::class, 'index'])
            ->name('profile');

        Route::post('/profile/update', [StudioProfileController::class, 'updateProfile'])
            ->name('profile.update');

        Route::post('/profile/password', [StudioProfileController::class, 'changePassword'])
            ->name('profile.password');

        Route::delete('/profile/delete', [StudioProfileController::class, 'destroyStudio'])
            ->name('profile.delete');

        /*
        |--------------------------------------------------------------------------
        | Albums
        |--------------------------------------------------------------------------
        */

        // Create album
        Route::get('/albums/create', [AlbumController::class, 'create'])
            ->name('albums.create');

        Route::post('/albums', [AlbumController::class, 'store'])
            ->name('albums.store');

        /*
        |--------------------------------------------------------------------------
        | Album Images / Upload / QR
        |--------------------------------------------------------------------------
        */
        Route::prefix('albums')->name('albums.')->group(function () {
            // Album list
            Route::get('/', [AlbumController::class, 'index'])
                ->name('index');

            // Upload images page
            Route::get('/{album}/upload', [StudioAlbumController::class, 'uploadForm'])
                ->name('upload.form');

            // Upload images action
            Route::post('/{album}/images', [StudioAlbumController::class, 'uploadImages'])
                ->name('upload.images');

            // Delete album
            Route::delete('/{album}', [AlbumController::class, 'destroy'])
                ->name('destroy');

            // Delete single image
            Route::delete('/images/{image}', [StudioAlbumController::class, 'destroyImage'])
                ->name('images.destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | Customer Selections
        |--------------------------------------------------------------------------
        */
        Route::get('/selections', [StudioCustomerSelectionController::class, 'index'])
            ->name('selections.index');

        Route::post('/selections/{album}/approve', [StudioCustomerSelectionController::class, 'approve'])
            ->name('selections.approve');

    });
