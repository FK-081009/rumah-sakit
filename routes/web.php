<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;

Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
Route::get('/pasien/tambah', [PasienController::class, 'create'])->name('pasien.create');
Route::post('/pasien/simpan', [PasienController::class, 'store'])->name('pasien.store');
Route::get('/pasien/edit/{id}', [PasienController::class, 'edit'])->name('pasien.edit');
Route::post('/pasien/update/{id}', [PasienController::class, 'update'])->name('pasien.update');
Route::get('/pasien/hapus/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');