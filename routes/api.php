<?php

// System
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Fallback System
// Route::fallback(function () {
//     return response()->json([
//         'status' => 'error',
//         'message' => 'Resource not found, (CARI APA? #DIMDEVS)',
//         'code' => 404,
//     ], 404);
// });

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::prefix('v1')->group(function() {
    // Example
    // Route::prefix('/categories')->controller(CategoryController::class)->group(function() {
    //     Route::get('/' , 'index')->name('api.categories.index');
    //     Route::post('/create' , 'create')->name('api.categories.create');
    //     Route::post('/update/{id}', 'update')->name('api.categories.update');
    //     Route::get('/show/{id}', 'show')->name('api.categories.show');
    //     Route::delete('/destroy/{id}', 'destroy')->name('api.categories.destroy');
    // });
});
