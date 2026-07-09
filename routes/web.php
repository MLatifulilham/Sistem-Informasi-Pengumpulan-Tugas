<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KelasMataKuliahController;
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataIbuController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

// ================= HALAMAN AWAL =================
Route::get('/', function () {
    return redirect()->route('login');
});

// ================= GUEST ROUTES =================
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ================= AUTHENTICATED ROUTES (semua role) =================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Ibu
    Route::get('/data-ibu/create', [DataIbuController::class, 'create'])->name('data-ibu.create');
    Route::post('/data-ibu', [DataIbuController::class, 'store'])->name('data-ibu.store');
    Route::get('/data-ibu/{dataIbu}/edit', [DataIbuController::class, 'edit'])->name('data-ibu.edit');
    Route::put('/data-ibu/{dataIbu}', [DataIbuController::class, 'update'])->name('data-ibu.update');

    // Wilayah (AJAX dropdown berjenjang)
    Route::prefix('wilayah')->name('wilayah.')->group(function () {
        Route::get('/provinces', [WilayahController::class, 'provinces'])->name('provinces');
        Route::get('/cities/{provinceCode}', [WilayahController::class, 'cities'])->name('cities');
        Route::get('/districts/{cityCode}', [WilayahController::class, 'districts'])->name('districts');
        Route::get('/villages/{districtCode}', [WilayahController::class, 'villages'])->name('villages');
    });

    // Tugas (pengumpulan tugas mahasiswa)
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/create/{kelasMataKuliah}', [TugasController::class, 'create'])->name('tugas.create');
    Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{tugas}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
    Route::put('/tugas/{tugas}', [TugasController::class, 'update'])->name('tugas.update');
});

// ================= ADMIN ROUTES (khusus role: admin) =================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Penugasan dosen ke kelas/mata kuliah (FR-07)
    Route::get('/kelas-mata-kuliah', [KelasMataKuliahController::class, 'index'])->name('kelas-mata-kuliah.index');
    Route::get('/kelas-mata-kuliah/create', [KelasMataKuliahController::class, 'create'])->name('kelas-mata-kuliah.create');
    Route::post('/kelas-mata-kuliah', [KelasMataKuliahController::class, 'store'])->name('kelas-mata-kuliah.store');
    Route::get('/kelas-mata-kuliah/{kelasMataKuliah}/edit', [KelasMataKuliahController::class, 'edit'])->name('kelas-mata-kuliah.edit');
    Route::put('/kelas-mata-kuliah/{kelasMataKuliah}', [KelasMataKuliahController::class, 'update'])->name('kelas-mata-kuliah.update');
    Route::delete('/kelas-mata-kuliah/{kelasMataKuliah}', [KelasMataKuliahController::class, 'destroy'])->name('kelas-mata-kuliah.destroy');

    // Mapping mahasiswa ke kelas (FR-08)
    Route::get('/mahasiswa', [AdminMahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::put('/mahasiswa/{mahasiswa}/kelas', [AdminMahasiswaController::class, 'updateKelas'])->name('mahasiswa.update-kelas');
});

// ================= DOSEN ROUTES (khusus role: dosen) =================
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/kelas', [DosenController::class, 'index'])->name('index');
    Route::get('/kelas/{kelasMataKuliah}/mahasiswa', [DosenController::class, 'mahasiswaList'])->name('mahasiswa');
    Route::get('/tugas/{tugas}', [DosenController::class, 'tugasDetail'])->name('tugas.detail');
    Route::put('/tugas/{tugas}/status', [DosenController::class, 'updateStatus'])->name('tugas.update-status');
});