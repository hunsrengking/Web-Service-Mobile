<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\Web\UserController;
use App\Http\Controllers\Auth\Web\AuthController;
use App\Http\Controllers\Role\Web\RoleController;
use App\Http\Controllers\Banner\Web\BannerController;
use App\Http\Controllers\Brand\Web\BrandController;
use App\Http\Controllers\Product\Web\ProductController;
use App\Http\Controllers\Category\Web\CategoryController;

// Public routes (accessible without authentication)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // User routes
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'formcreate'])->name('users.formcreate');
    Route::post('/users/create', [UserController::class, 'createUser'])->name('users.create');
    Route::get('/users/viewuser/{id}', [UserController::class, 'viewUser'])->name('users.view');
    Route::get('/users/edituser/{id}', [UserController::class, 'formedite'])->name('users.formedite');
    Route::post('/users/update/{id}', [UserController::class, 'updateUser'])->name('users.update');
    Route::put('/users/delete/{id}', [UserController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/changepassword/{id}', [UserController::class, 'changePassword'])->name('users.changepassword');
    //End User routes

    // Manage Roles and Permissions
    Route::get('/admin/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/admin/roles/create', [RoleController::class, 'formcreate'])->name('roles.formcreate');
    Route::post('/admin/roles/create', [RoleController::class, 'createRole'])-> name('roles.create');
    Route::get('/admin/roles/viewrole/{id}', [RoleController::class, 'viewRole'])->name('roles.view');
    Route::get('/admin/roles/edit/{id}', [RoleController::class, 'formedite'])->name('roles.formedite');
    Route::put('/admin/roles/update/{id}', [RoleController::class, 'updateRole'])->name('roles.update');
    Route::put('/admin/roles/delete/{id}', [RoleController::class, 'disableRole'])->name('roles.disable');
    Route::put('/admin/roles/{id}', [RoleController::class, 'deleteRole'])->name('roles.delete');
    // End Manage Roles and Permissions

    // Banner routes
    // Route::resource('banner', BannerController::class);
    Route::get('banner', [BannerController::class, 'index'])->name('banners.index');
    Route::get('banner/create', [BannerController::class, 'create'])->name('banners.create');
    Route::post('banner/store', [BannerController::class, 'store'])->name('banners.store');
    Route::get('banner/edit/{id}', [BannerController::class, 'edit'])->name('banners.edit');
    Route::put('banner/update/{id}', [BannerController::class, 'update'])->name('banners.update');
    Route::put('banner/delete/{id}', [BannerController::class, 'destroy'])->name('banners.destroy');
    Route::get('banner/view/{id}', [BannerController::class, 'show'])->name('banners.show');
    Route::put('banner/disable/{id}', [BannerController::class, 'disable'])->name('banners.disable');
    Route::put('banner/enable/{id}', [BannerController::class, 'enable'])->name('banners.enable');
    Route::put('banner/active/{id}', [BannerController::class, 'Active'])->name('banners.active');

    // End Banner routes
    // Brand routes
    Route::resource('brands', BrandController::class);
    // End Brand routes
    // Product routes
    Route::resource('products', ProductController::class);
    // End Product routes
    // Category routes
    Route::resource('categories', CategoryController::class);
    // End Category routes


    // Dashboard and other protected pages
    Route::get('/home', function () {
        return view('dashboard.welcome');
    })->name('home');

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::get('/inbox', function () {
        return view('email.inbox');
    })->name('inbox');

    // This logout route should probably use the AuthController's logout method instead
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
});

// You might want to add a fallback route for 404 pages
Route::fallback(function () {
    return redirect()->route('login');
});

Route::get('/session-check', function() {
    return response()->json(['valid' => auth()->check()]);
})->middleware('auth');
