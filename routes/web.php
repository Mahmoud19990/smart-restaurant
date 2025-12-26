<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\QrController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| QR Ordering (Customer)
|--------------------------------------------------------------------------
*/

Route::get('/qr/table/{table}', [QrController::class, 'showMenu']);
Route::post('/qr/table/{table}/add/{item}', [QrController::class, 'addToCart']);
Route::get('/qr/table/{table}/cart', [QrController::class, 'viewCart']);
Route::post('/qr/table/{table}/order', [QrController::class, 'placeOrder']);

/*
|--------------------------------------------------------------------------
| Authenticated User Routes (Breeze)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Menu CRUD
        Route::get('/menu', [MenuController::class, 'index']);
        Route::get('/menu/create', [MenuController::class, 'create']);
        Route::post('/menu', [MenuController::class, 'store']);
        Route::get('/menu/{id}/edit', [MenuController::class, 'edit']);
        Route::put('/menu/{id}', [MenuController::class, 'update']);
        Route::delete('/menu/{id}', [MenuController::class, 'destroy']);

        // Orders Management
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    });

    Route::get('/admin/tables', function () {
    return view('admin.tables');
})->middleware(['auth','admin']);

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
