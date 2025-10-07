<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruBKController;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('/siswa', [AdminController::class, 'siswa'])->name('siswa');
    Route::get('/siswa/create', [AdminController::class, 'createSiswa'])->name('siswa.create');
    Route::post('/siswa', [AdminController::class, 'storeSiswa'])->name('siswa.store');
    Route::get('/siswa/{id}/edit', [AdminController::class, 'editSiswa'])->name('siswa.edit');
    Route::put('/siswa/{id}', [AdminController::class, 'updateSiswa'])->name('siswa.update');
    Route::delete('/siswa/{id}', [AdminController::class, 'deleteSiswa'])->name('siswa.delete');

    Route::get('/kriteria', [AdminController::class, 'kriteria'])->name('kriteria');
    Route::get('/kriteria/create', [AdminController::class, 'createKriteria'])->name('kriteria.create');
    Route::post('/kriteria', [AdminController::class, 'storeKriteria'])->name('kriteria.store');
    Route::get('/kriteria/{id}/edit', [AdminController::class, 'editKriteria'])->name('kriteria.edit');
    Route::put('/kriteria/{id}', [AdminController::class, 'updateKriteria'])->name('kriteria.update');
    Route::delete('/kriteria/{id}', [AdminController::class, 'deleteKriteria'])->name('kriteria.delete');

    Route::get('/hasil', [AdminController::class, 'hasilMoora'])->name('hasil');
});

Route::middleware(['auth', 'role:guru_bk'])->prefix('guru-bk')->name('guru_bk.')->group(function () {
    Route::get('/dashboard', [GuruBKController::class, 'dashboard'])->name('dashboard');

    Route::get('/penilaian', [GuruBKController::class, 'penilaian'])->name('penilaian');
    Route::get('/penilaian/{siswaId}', [GuruBKController::class, 'inputPenilaian'])->name('penilaian.input');
    Route::post('/penilaian/{siswaId}', [GuruBKController::class, 'storePenilaian'])->name('penilaian.store');

    Route::get('/moora', [GuruBKController::class, 'prosesMoora'])->name('moora');
    Route::post('/moora/hitung', [GuruBKController::class, 'hitungMoora'])->name('moora.hitung');

    Route::get('/hasil', [GuruBKController::class, 'hasil'])->name('hasil');
    Route::get('/hasil/{siswaId}', [GuruBKController::class, 'detailHasil'])->name('hasil.detail');
});

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
});
