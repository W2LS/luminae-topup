<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Rute Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Rute Auth (Sesuai Syarat Modul UAP)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
});

// Rute Dashboard (Wajib Terproteksi JWT nantinya)
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::view('/categories', 'categories');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
