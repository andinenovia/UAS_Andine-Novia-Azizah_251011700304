<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPertandinganController;
use App\Http\Controllers\AdminKelolaController;

// HALAMAN PUBLIK
Route::view('/', 'pertandingan.beranda')->name('home');

Route::get('/jadwal-pertandingan', [PertandinganController::class, 'index'])
    ->name('pertandingan.index');

Route::get('/jadwal-pertandingan/{id}', [PertandinganController::class, 'show'])
    ->name('pertandingan.show');

Route::view('/tentang-kami', 'pertandingan.tentang')
    ->name('tentang');

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// HALAMAN ADMIN (WAJIB LOGIN)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');

    Route::get('/laporan/pdf', [AdminLaporanController::class, 'index'])
        ->name('laporan.pdf');

    Route::resource('pertandingan', AdminPertandinganController::class);

    // KELOLA ADMIN
    Route::resource('admins', AdminKelolaController::class)
        ->except(['show']);

});
