<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index']);

// Auth
Route::get('/auth',           [AuthController::class, 'index']);
Route::post('/auth/login',    [AuthController::class, 'login']);
Route::get('/auth/register',  [AuthController::class, 'register']);
Route::post('/auth/tambah',   [AuthController::class, 'tambah']);
Route::post('/auth/logout',   [AuthController::class, 'logout']);

// Katalog (bisa diakses tanpa login)
Route::get('/buku/katalog',   [BukuController::class, 'katalog']);
Route::post('/buku/cari',     [BukuController::class, 'cari']);

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['isAdmin'])->group(function () {
    Route::get('/admin',                      [AdminController::class, 'index']);

    // Buku CRUD
    Route::get('/buku',                       [BukuController::class, 'index']);
    Route::get('/buku/form',                  [BukuController::class, 'form']);
    Route::get('/buku/form/{id}',             [BukuController::class, 'form']);
    Route::post('/buku/tambah',               [BukuController::class, 'tambah']);
    Route::post('/buku/ubah',                 [BukuController::class, 'ubah']);
    Route::get('/buku/hapus/{id}',            [BukuController::class, 'hapus']);

    // Peminjaman (admin)
    Route::get('/peminjaman',                 [PeminjamanController::class, 'index']);
    Route::get('/peminjaman/tambah',          [PeminjamanController::class, 'tambah']);
    Route::post('/peminjaman/prosessAdmin',   [PeminjamanController::class, 'prosessAdmin']);
    Route::get('/peminjaman/setujui/{id}',    [PeminjamanController::class, 'setujui']);
    Route::get('/peminjaman/tolak/{id}',      [PeminjamanController::class, 'tolak']);
    Route::get('/peminjaman/kembali/{id}',    [PeminjamanController::class, 'kembali']);
});

// ─── Mahasiswa Routes ─────────────────────────────────────────────────────────
Route::middleware(['isMahasiswa'])->group(function () {
    Route::get('/mahasiswa',                  [MahasiswaController::class, 'index']);
    Route::post('/peminjaman/ajukan',         [PeminjamanController::class, 'ajukan']);
});
