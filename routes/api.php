<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\KategoriController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Prodi
Route::get('/prodi', [ProdiController::class, 'index']);
Route::get('/prodi/tambah', [ProdiController::class, 'create']);
Route::post('/prodi/simpan', [ProdiController::class, 'store']);
Route::get('/prodi/edit/{id}', [ProdiController::class, 'show']);
Route::put('/prodi/update/{id}', [ProdiController::class, 'update']);
Route::delete('/prodi/hapus/{id}', [ProdiController::class, 'destroy']);

// Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create']);
Route::post('/mahasiswa/simpan', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);
Route::put('/mahasiswa/update/{id}', [MahasiswaController::class, 'update']);
Route::delete('/mahasiswa/hapus/{id}', [MahasiswaController::class, 'destroy']);

// Media
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/tambah', [MediaController::class, 'create']);
Route::post('/media/simpan', [MediaController::class, 'store']);
Route::get('/media/{id}', [MediaController::class, 'show']);
Route::put('/media/update/{id}', [MediaController::class, 'update']);
Route::delete('/media/hapus/{id}', [MediaController::class, 'destroy']);

// kategori
Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/tambah', [KategoriController::class, 'create']);
Route::post('/kategori/simpan', [KategoriController::class, 'store']);
Route::get('/kategori/{id}', [KategoriController::class, 'show']);
Route::put('/kategori/update/{id}', [KategoriController::class, 'update']);
Route::delete('/kategori/hapus/{id}', [KategoriController::class, 'destroy']);