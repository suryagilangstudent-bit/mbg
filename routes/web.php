<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AnggaranController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Depan (Public)
Route::get('/', function () {
    $menus = \App\Models\Menu::all();
    $anggarans = \App\Models\Anggaran::all();
    return view('welcome', compact('menus', 'anggarans'));
})->name('home');

// 2. Fitur Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Area Admin (Harus Login)
Route::middleware(['auth'])->group(function () {
    
    // Halaman Dashboard
    Route::get('/admin/dashboard', function () {
        
        $menus = \App\Models\Menu::all();
        $anggarans = \App\Models\Anggaran::all();
        return view('admin.dashboard', compact('menus', 'anggarans'));
    })->name('admin.dashboard');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    // CRUD Menu
    Route::post('/admin/menu/store', [MenuController::class, 'store'])->name('menu.store');
    Route::delete('/admin/menu/delete/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');

    // CRUD Anggaran
    Route::post('/admin/anggaran/store', [AnggaranController::class, 'store'])->name('anggaran.store');
    Route::delete('/admin/anggaran/delete/{id}', [AnggaranController::class, 'destroy'])->name('anggaran.destroy');



// Jalur Rute Kelola Menu
Route::get('/admin/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/admin/menu', [MenuController::class, 'store'])->name('menu.store');
Route::put('/admin/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
Route::delete('/admin/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');

// Jalur Rute Kelola Anggaran
Route::get('/admin/anggaran', [AnggaranController::class, 'index'])->name('anggaran.index');
Route::post('/admin/anggaran', [AnggaranController::class, 'store'])->name('anggaran.store');
Route::put('/admin/anggaran/{id}', [AnggaranController::class, 'update'])->name('anggaran.update');
Route::delete('/admin/anggaran/{id}', [AnggaranController::class, 'destroy'])->name('anggaran.destroy');
    });