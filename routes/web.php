<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnpundungController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return 'welcome';
});

// Auth routes (show forms)
Route::get('/login', [AuthController::class, 'showLogin'])->name('annpundung.login');
Route::post('/login', [AuthController::class, 'login'])->name('annpundung.login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('annpundung.register');
Route::post('/register', [AuthController::class, 'register'])->name('annpundung.register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('annpundung.logout');

// Dashboard (protected)
Route::get('/dashboard', [AnnpundungController::class, 'dashboard'])->middleware('auth')->name('annpundung.dashboard');
Route::get('/pencegahan', [AnnpundungController::class, 'pencegahan'])->name('annpundung.pencegahan');