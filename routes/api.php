<?php


use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\NilaiController;
use Illuminate\Support\Facades\Route;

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

Route::post('/login', [UserController::class, 'login']);
Route::get('/kelas', [KelasController::class, 'index']);
Route::post('/kelas', [KelasController::class, 'store']);

Route::get('/mapel/{kelas_id}', [MapelController::class, 'index']);
Route::post('/mapel', [MapelController::class, 'store']);

Route::get('/soal/{mapel_id}', [SoalController::class, 'index']);
Route::post('/soal', [SoalController::class, 'store']);
Route::post('/soal/import', [SoalController::class, 'import']);
Route::get('/soal/{mapel_id}', [SoalController::class, 'index']);
Route::get('/soal/{mapel_id}', [SoalController::class, 'getByMapel']);


Route::post('/nilai', [NilaiController::class, 'store']);
Route::get('/nilai/{user_id}', [NilaiController::class, 'show']);

