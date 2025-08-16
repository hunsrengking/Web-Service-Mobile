<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\API\AuthController;
use App\Http\Controllers\User\API\UserController;
use App\Http\Controllers\Banner\API\BannerController;


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


});

    Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'getAllUser']);
    Route::get('/{id}', [UserController::class, 'getUserByID']);
    Route::post('/', [UserController::class, 'createUser']);
    Route::put('/{id}', [UserController::class, 'userUpdate']);
    Route::delete('/{id}', [UserController::class, 'userDelete']);
});

    Route::prefix('banners')->group(function () {
        Route::get('/', [BannerController::class, 'getActiveBanners']);
        // Route::get('/', [BannerController::class, 'index']);
        // Route::get('/{id}', [BannerController::class, 'show']);
        // Route::post('/', [BannerController::class, 'store']);
        // Route::put('/{id}', [BannerController::class, 'update']);
        // Route::delete('/{id}', [BannerController::class, 'destroy']);
    });