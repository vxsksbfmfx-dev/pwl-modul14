<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\mahasiswaController;
use App\Http\Controllers\prodiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa', [mahasiswaController::class, 'index']);
Route::get('/mahasiswa/show/{id}', [mahasiswaController::class, 'show']);
Route::delete('/mahasiswa/destroy/{id}', [mahasiswaController::class, 'destroy']);
Route::post('/mahasiswa', [mahasiswaController::class, 'store']);
Route::put('/mahasiswa/update/(id)', [mahasiswaController::class, 'update']);

Route::get('/prodi', [prodiController::class, 'index']);
Route::get('/prodi/show/{id}', [prodiController::class, 'show']);
Route::delete('/prodi/destroy/{id}', [prodiController::class, 'destroy']);
Route::post('/prodi', [ProdiController::class, 'store']);
Route::put('/prodi/update/(id)', [prodiController::class, 'update']);