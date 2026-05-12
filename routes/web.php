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
});