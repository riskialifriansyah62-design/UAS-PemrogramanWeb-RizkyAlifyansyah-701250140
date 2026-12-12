<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PenggajianController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('karyawan', KaryawanController::class)->except('show');

Route::resource('penggajian', PenggajianController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy']);