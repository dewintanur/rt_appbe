<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\RumahController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenghuniRumahController;
Route::apiResource('penghuni', PenghuniController::class);
Route::apiResource('rumah', RumahController::class);
Route::apiResource('pembayaran', PembayaranController::class);
Route::apiResource('pengeluaran', PengeluaranController::class);

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/assign', [PenghuniRumahController::class, 'assign']);
Route::get('/pembayaran/history/{id}', [PembayaranController::class, 'history']);
Route::get('/belum-bayar', [PembayaranController::class, 'belumBayar']);
Route::get('/summary-full', [PembayaranController::class, 'summaryFull']);
Route::get('/detail-bulanan/{bulan}', [PembayaranController::class, 'detailBulanan']);
Route::get('/saldo', [PembayaranController::class, 'saldo']);