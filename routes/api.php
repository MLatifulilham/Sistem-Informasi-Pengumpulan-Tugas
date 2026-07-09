<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DataIbuController;
use App\Http\Controllers\Api\TugasController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

// ================= PUBLIC (tanpa login) =================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Data wilayah untuk dropdown di mobile (tidak perlu login untuk lihat data ini)
Route::prefix('wilayah')->group(function () {
    Route::get('/provinces', [WilayahController::class, 'provinces']);
    Route::get('/cities/{provinceCode}', [WilayahController::class, 'cities']);
    Route::get('/districts/{cityCode}', [WilayahController::class, 'districts']);
    Route::get('/villages/{districtCode}', [WilayahController::class, 'villages']);
});

// ================= PROTECTED (wajib bawa Bearer Token) =================
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Data Ibu
    Route::get('/data-ibu', [DataIbuController::class, 'show']);
    Route::post('/data-ibu', [DataIbuController::class, 'store']);
    Route::put('/data-ibu/{dataIbu}', [DataIbuController::class, 'update']);

    // Tugas
    Route::get('/tugas', [TugasController::class, 'index']);
    Route::post('/tugas', [TugasController::class, 'store']);
    Route::get('/tugas/{tugas}', [TugasController::class, 'show']);
    Route::put('/tugas/{tugas}', [TugasController::class, 'update']);
});