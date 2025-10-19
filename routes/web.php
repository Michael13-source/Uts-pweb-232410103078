<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController; // <--- Ini penting!

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute untuk menampilkan halaman
Route::get('/', [PageController::class, 'login'])->name('login.form');
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');

// Rute untuk memproses data login (method POST)
Route::post('/login-process', [PageController::class, 'handleLogin'])->name('login.process');