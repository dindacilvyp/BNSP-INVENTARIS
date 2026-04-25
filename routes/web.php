<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::get('/barang/export/xlsx', [BarangController::class, 'exportXlsx'])->name('barang.export.xlsx');
Route::get('/barang/export/pdf',  [BarangController::class, 'exportPdf'])->name('barang.export.pdf');

Route::resource('barang', BarangController::class)->except(['show']);