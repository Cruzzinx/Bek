<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\NilaiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [UserController::class, 'login']);

// CRUD Kelas
Route::get('/kelas', [KelasController::class, 'index']);
Route::post('/kelas', [KelasController::class, 'store']);
Route::put('/kelas/{id}', [KelasController::class, 'update']);
Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);

// CRUD Mapel (terhubung ke kelas)
Route::get('/mapel/{kelas_id}', [MapelController::class, 'index']);
Route::post('/mapel', [MapelController::class, 'store']);
Route::put('/mapel/{id}', [MapelController::class, 'update']);
Route::delete('/mapel/{id}', [MapelController::class, 'destroy']);

// CRUD Soal (terhubung ke mapel)
Route::get('/soal/{mapel_id}', [SoalController::class, 'index']);
Route::post('/soal/import', [SoalController::class, 'import']);
Route::put('/soal/{id}', [SoalController::class, 'update']);
Route::delete('/soal/{id}', [SoalController::class, 'destroy']);


// Nilai
Route::post('/nilai', [NilaiController::class, 'store']);
Route::get('/nilai/{user_id}', [NilaiController::class, 'show']);
