<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DistributorController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MerchantController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UMKMController;
use App\Http\Controllers\Admin\AuthController;

/*
|--------------------------------------------------------------------------
| ADMIN Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('dashboard')->name('dashboard.')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('authentications.login');
    Route::get('/register', 'register')->name('authentications.register');
    Route::post('/store', 'store')->name('authentications.store');
    // Route::get('/register', 'registerRole')->name('authentications.register'); // Redirects to select-role
    Route::get('/register/{role}', 'registerRole')->name('authentications.register.with-role')
        ->where('role', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}'); // UUID pattern
    Route::get('/select-role', 'selectRole')->name('authentications.select-role');
    Route::post('/register-store', 'registerStore')->name('authentications.register-store');
    Route::get('/logout', 'logout')->name('authentications.logout');
    Route::get('/forgot-password', 'forgotPassword')->name('authentications.forgot-password');
    Route::get('/test-event', 'testEvent')->name('authentications.test-event');
    Route::get('/verification', 'verificationForm')->name('authentications.verification.form');
     Route::get('reset-password', [AuthController::class, 'resetPasswordForm'])->name('reset-password.form');
    Route::post('/forgot-password/request', [AuthController::class, 'sendVerificationCode'])->name('dashboard.authentications.forgot-password.request');
});

Route::prefix('dashboard')->name('dashboard.')->controller(AdminController::class)->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Role
        Route::prefix('roles')->controller(RoleController::class)->group(function () {
            Route::get('/', 'index')->name('roles.index');
            Route::get('/create', 'create')->name('roles.create');
            Route::post('/create/store', 'store')->name('roles.store');
            Route::get('/edit/{id}', 'edit')->name('roles.edit');
            Route::put('/edit/update/{id}', 'update')->name('roles.update');
            Route::get('/detail/{id}', 'show')->name('roles.show');
            Route::delete('/delete/{id}', 'destroy')->name('roles.destroy');
        });

        // Permission
        Route::prefix('permissions')->controller(PermissionController::class)->group(function () {
            Route::get('/', 'index')->name('permissions.index');
            Route::get('/create', 'create')->name('permissions.create');
            Route::post('/create/store', 'store')->name('permissions.store');
            Route::get('/edit/{id}', 'edit')->name('permissions.edit');
            Route::put('/edit/update/{id}', 'update')->name('permissions.update');
            Route::get('/detail/{id}', 'show')->name('permissions.show');
            Route::delete('/delete/{id}', 'destroy')->name('permissions.destroy');
        });

        // Admin Panel
        Route::prefix('admins')->controller(AdminController::class)->group(function () {
            Route::get('/', 'index')->name('admins.index');
            Route::get('/create', 'create')->name('admins.create');
            Route::post('/create/store', 'store')->name('admins.store');
            Route::get('/edit/{id}', 'edit')->name('admins.edit');
            Route::put('/edit/update/{id}', 'update')->name('admins.update');
            Route::get('/detail/{id}', 'show')->name('admins.show');
            Route::delete('/delete/{id}', 'destroy')->name('admins.destroy');
        });

        // Distributor
        Route::prefix('distributors')->controller(DistributorController::class)->group(function () {
            Route::get('/', 'index')->name('distributors.index');
            Route::get('/create', 'create')->name('distributors.create');
            Route::post('/create/store', 'store')->name('distributors.store');
            Route::get('/edit/{id}', 'edit')->name('distributors.edit');
            Route::put('/edit/update/{id}', 'update')->name('distributors.update');
            Route::get('/detail/{id}', 'show')->name('distributors.show');
            Route::delete('/delete/{id}', 'destroy')->name('distributors.destroy');
        });

        // UMKM
        Route::prefix('umkms')->controller(UMKMController::class)->group(function () {
            Route::get('/', 'index')->name('umkms.index');
            Route::get('/create', 'create')->name('umkms.create');
            Route::post('/create/store', 'store')->name('umkms.store');
            Route::get('/edit/{id}', 'edit')->name('umkms.edit');
            Route::put('/edit/update/{id}', 'update')->name('umkms.update');
            Route::get('/detail/{id}', 'show')->name('umkms.show');
            Route::delete('/delete/{id}', 'destroy')->name('umkms.destroy');
        });

        // Product
        Route::prefix('products')->controller(ProductController::class)->group(function () {
            Route::get('/', 'index')->name('products.index');
            Route::get('/create', 'create')->name('products.create');
            Route::post('/create/store', 'store')->name('products.store');
            Route::get('/edit/{id}', 'edit')->name('products.edit');
            Route::put('/edit/update/{id}', 'update')->name('products.update');
            Route::get('/detail/{id}', 'show')->name('products.show');
            Route::delete('/delete/{id}', 'destroy')->name('products.destroy');
            Route::get('/catalog', 'catalogProducts')->name('products.catalog');
        });

        // Merchant
        Route::prefix('merchants')->controller(MerchantController::class)->group(function () {
            Route::get('/', 'index')->name('merchants.index');
            Route::get('/create', 'create')->name('merchants.create');
            Route::post('/create/store', 'store')->name('merchants.store');
            Route::get('/edit/{id}', 'edit')->name('merchants.edit');
            Route::put('/edit/update/{id}', 'update')->name('merchants.update');
            Route::get('/detail/{id}', 'show')->name('merchants.show');
            Route::delete('/delete/{id}', 'destroy')->name('merchants.destroy');
        });
    });
});
