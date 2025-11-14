<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TasbihCategoryController;
use App\Http\Controllers\Admin\TasbihDuaController;
use App\Http\Controllers\TasbihClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TasbihClientController::class, 'index'])->name('client.home');
Route::get('/category/{slug}', [TasbihClientController::class, 'showCategory'])
    ->name('client.category.show');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', TasbihCategoryController::class)
            ->except(['show', 'create', 'edit']);

        Route::resource('duas', TasbihDuaController::class)
            ->except(['show', 'create', 'edit']);
    });
});
