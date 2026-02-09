<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\FaceSearchController;

Route::get('/search', [FaceSearchController::class, 'index'])
    ->name('user.search');

Route::post('/search', [FaceSearchController::class, 'search'])
    ->name('user.search.run');

// Backward compatibility for older QR links
Route::get('/customer/search', function (Request $request) {
    $albumId = $request->query('album');
    return redirect()->to('/search?album=' . $albumId);
});
