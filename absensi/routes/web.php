<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScanController;

Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
Route::post('/scan', [ScanController::class, 'store'])->name('scan.store');


Route::get('/', function () {
    return view('welcome');
});

// Route untuk QR
Route::get('/qr', [QrController::class, 'show'])->name('qr.show');

// Route untuk absen
Route::get('/absen/{token}', [AttendanceController::class, 'absen'])->name('absen');
