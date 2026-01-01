<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\CategoryController; // Pastikan ini di-import
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes - Luminae Topup Project
|--------------------------------------------------------------------------
*/

// 1. RUTE PUBLIK: Bisa diakses tanpa login (Landing Page)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Rute untuk menampilkan data di halaman depan
Route::get('games', [GameController::class, 'index']);
Route::get('public-categories', [CategoryController::class, 'index']);
Route::post('/reduce-stock/{id}', [GameController::class, 'reduceStock']);


// 2. RUTE TERPROTEKSI: Wajib membawa Token JWT (Dashboard Admin)
Route::middleware('auth:api')->group(function () {

    // Melihat Profil Admin
    Route::get('user-profile', function() {
        return Auth::user();
    });


    // Fitur Manajemen Produk (Diamond)
    Route::post('games', [GameController::class, 'store']);
    Route::put('games/{id}', [GameController::class, 'update']);
    Route::delete('games/{id}', [GameController::class, 'destroy']);

    // Fitur Manajemen Game Utama (Kategori)
    Route::get('categories', [CategoryController::class, 'index']);   // Load di tabel kategori
    Route::post('categories', [CategoryController::class, 'store']); // Simpan kategori baru
    Route::delete('categories/{id}', [CategoryController::class, 'destroy']); // Hapus kategori

});
