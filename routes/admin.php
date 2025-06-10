<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoleController;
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
    Route::post('/store', 'store')->name('authentications.store');
    Route::get('/register', 'register')->name('authentications.register'); // Redirects to select-role
    Route::get('/register/{role}', 'register')->name('authentications.register.with-role')
        ->where('role', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}'); // UUID pattern
    Route::get('/select-role', 'selectRole')->name('authentications.select-role');
    Route::post('/register-store', 'registerStore')->name('authentications.register-store');
    Route::get('/logout', 'logout')->name('authentications.logout');
    Route::get('/forgot-password', 'forgotPassword')->name('authentications.forgot-password');
    Route::get('/test-event', 'testEvent')->name('authentications.test-event');
});

Route::prefix('dashboard')->name('dashboard.')->controller(AdminController::class)->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::get('/', 'dashboard')->name('index');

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
    });
});
