<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminPasskey;
use Illuminate\Support\Facades\Route;

/* ---------- Halaman pelanggan ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');

/* ---------- Admin: masuk dengan passkey ---------- */
Route::get('/admin/masuk', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/masuk', [AdminAuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('admin.login.post');

/* ---------- Admin: halaman yang dilindungi ---------- */
Route::middleware(AdminPasskey::class)
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('menus.index');
        Route::get('/menu/tambah', [MenuController::class, 'create'])->name('menus.create');
        Route::post('/menu', [MenuController::class, 'store'])->name('menus.store');
        Route::get('/menu/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
        Route::post('/menu/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
        Route::post('/menu-massal', [MenuController::class, 'bulk'])->name('menus.bulk');

        Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');

        Route::post('/keluar', [AdminAuthController::class, 'logout'])->name('logout');
    });
