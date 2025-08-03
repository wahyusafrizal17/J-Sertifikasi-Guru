<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DataGuruController;
use App\Http\Controllers\DataPrestasiController;
use App\Http\Controllers\DataSertifikasiController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\UpdateProfileController;

Auth::routes();

Route::middleware('auth')->group(function () {

    Route::get('/', [HomeController::class, 'index']);
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/pesan', [PesanController::class, 'index']);
    Route::post('/pesan', [PesanController::class, 'kirimPesan']);

    Route::get('/profile', [UpdateProfileController::class, 'index']);
    Route::put('/profile', [UpdateProfileController::class, 'update']);

    // Untuk Administrator
    Route::group(['middleware' => 'CheckRole:Administrator'], function () {
        Route::get('/data-guru/export-pdf', [DataGuruController::class, 'exportPdf']);
        Route::resource('/data-guru', DataGuruController::class);
        Route::resource('/data-prestasi', DataPrestasiController::class);
        Route::resource('/data-sertifikasi', DataSertifikasiController::class);
    });

    // Untuk Kepala Sekolah
    Route::group(['middleware'  => 'CheckRole:Kepala Sekolah'], function () {
        Route::get('/guru', [GuruController::class, 'index']);
        Route::get('/guru/{id}', [GuruController::class, 'show']);
        Route::get('/guru/laporan/{id}', [GuruController::class, 'laporanPdf']);

        // ✅ Route untuk menyimpan status pengajuan NUPTK (sudah diberi nama)
        Route::post('/guru/ajuan-nuptk/{id}', [GuruController::class, 'ajuanNUPTK'])->name('guru.update_ajuan');
    });
});
