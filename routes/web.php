<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Route Guest
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Protected (Harus Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Nanti tambahkan route pegawai, absensi, dll disini

    Route::get('/absensi', [App\Http\Controllers\AbsensiController::class, 'index'])->name('absensi.index');
Route::post('/absensi/import', [App\Http\Controllers\AbsensiController::class, 'import'])->name('absensi.import');
Route::get('/absensi/template', [App\Http\Controllers\AbsensiController::class, 'downloadTemplate'])->name('absensi.template');
Route::get('/tpp', [App\Http\Controllers\TppController::class, 'index'])->name('tpp.index');
Route::post('/tpp/hitung', [App\Http\Controllers\TppController::class, 'store'])->name('tpp.hitung');
Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/slip/{id}', [App\Http\Controllers\LaporanController::class, 'cetakSlip'])->name('laporan.slip');
Route::get('/laporan/cetak-rekap', [App\Http\Controllers\LaporanController::class, 'cetakRekap'])->name('laporan.cetak_rekap');
// Master Pegawai
Route::get('/pegawai', [App\Http\Controllers\PegawaiController::class, 'index'])->name('pegawai.index');
Route::post('/pegawai', [App\Http\Controllers\PegawaiController::class, 'store'])->name('pegawai.store');
Route::put('/pegawai/{id}', [App\Http\Controllers\PegawaiController::class, 'update'])->name('pegawai.update');
Route::delete('/pegawai/{id}', [App\Http\Controllers\PegawaiController::class, 'destroy'])->name('pegawai.destroy');

// Setting Jam Kerja
Route::get('/setting', [App\Http\Controllers\SettingController::class, 'index'])->name('setting.index');
Route::post('/setting', [App\Http\Controllers\SettingController::class, 'update'])->name('setting.update');
Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
Route::post('/users', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
Route::put('/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

// Modul Manual
Route::get('/manual/disiplin', [App\Http\Controllers\ManualTppController::class, 'indexDisiplin'])->name('manual.disiplin');
Route::put('/manual/disiplin/{id}', [App\Http\Controllers\ManualTppController::class, 'updateDisiplin'])->name('manual.disiplin.update');

Route::get('/manual/kinerja', [App\Http\Controllers\ManualTppController::class, 'indexKinerja'])->name('manual.kinerja');
Route::put('/manual/kinerja/{id}', [App\Http\Controllers\ManualTppController::class, 'updateKinerja'])->name('manual.kinerja.update');

Route::get('/manual/final', [App\Http\Controllers\ManualTppController::class, 'indexFinal'])->name('manual.final');
});