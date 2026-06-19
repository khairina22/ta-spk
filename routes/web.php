<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\KuesionerController;
use App\Http\Controllers\Admin\PreferensiController;
use App\Http\Controllers\Admin\HasilRekomendasiController;
use App\Http\Controllers\Admin\ProfileController;

// Public (Siswa)
Route::get('/', [SiswaController::class,'home'])->name('home');
Route::get('/daftar', [SiswaController::class,'create'])->name('siswa.create');
Route::post('/daftar', [SiswaController::class,'store'])->name('siswa.store');
Route::get('/rekomendasi/{id}', [RekomendasiController::class,'show'])->name('rekomendasi.show');

// Admin auth
Route::get('/admin/login', [AuthController::class,'showLogin'])->name('admin.login');
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class,'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class,'logout'])->name('admin.logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function(){
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class,'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class,'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password', [ProfileController::class,'updatePassword'])->name('profile.password.update');

    Route::get('setup', [\App\Http\Controllers\Admin\SetupController::class,'index'])->name('setup.index');
    Route::post('setup/clear', [\App\Http\Controllers\Admin\SetupController::class,'clearSeededData'])->name('setup.clear');

    Route::resource('prodi', ProdiController::class);
    Route::resource('mapel', MapelController::class);

    Route::resource('kuesioner', KuesionerController::class);

    Route::get('preferensi', [PreferensiController::class,'index'])->name('preferensi.index');
    Route::get('preferensi/edit', [PreferensiController::class,'edit'])->name('preferensi.edit');
    Route::post('preferensi', [PreferensiController::class,'update'])->name('preferensi.update');

    Route::get('hasil', [HasilRekomendasiController::class,'index'])->name('hasil.index');
    Route::delete('hasil/siswa/{siswa}', [HasilRekomendasiController::class,'destroy'])->name('hasil.destroy');
    Route::delete('hasil/minggu-ini', [HasilRekomendasiController::class,'destroyWeek'])->name('hasil.destroy.week');
    Route::delete('hasil/bulan-ini', [HasilRekomendasiController::class,'destroyMonth'])->name('hasil.destroy.month');
    Route::delete('hasil/tahun-ini', [HasilRekomendasiController::class,'destroyYear'])->name('hasil.destroy.year');
    Route::delete('hasil/all', [HasilRekomendasiController::class,'destroyAll'])->name('hasil.destroy.all');
});
