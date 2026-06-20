<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Route Siswa & Import
    Route::resource('siswa', SiswaController::class);
    Route::post('siswa/import', [SiswaController::class, 'importExcel'])->name('siswa.import');
    // Tambahkan ini di bawah route siswa sebelumnya
Route::get('siswa/{id}/nilai', [SiswaController::class, 'show'])->name('siswa.show');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
// Route CRUD bawaan
Route::resource('nilai', NilaiController::class);
// Wajib diletakkan DI ATAS Route::resource
Route::get('nilai/export/excel', [NilaiController::class, 'exportExcel'])->name('nilai.export');
Route::post('nilai/import/excel', [NilaiController::class, 'importExcel'])->name('nilai.import');

// Route PDF
Route::get('nilai/export/pdf', [NilaiController::class, 'exportPdf'])->name('nilai.export.pdf');
Route::get('nilai/cetak/{id}', [NilaiController::class, 'cetakStruk'])->name('nilai.cetak');
});



require __DIR__.'/auth.php';
