<?php

use App\Http\Controllers\SiswaController;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiswaController::class, 'dashboard'])->name('dashboard');
Route::get('/datasiswa', [SiswaController::class, 'dataSiswa'])->name('dataSiswa');
Route::get('/kelas', [SiswaController::class, 'dataKelas'])->name('dataKelas');
Route::get('/nilai', [SiswaController::class, 'dataNilai'])->name('dataNilai');
Route::get('/laporan', [SiswaController::class, 'dataLaporan'])->name('dataLaporan');