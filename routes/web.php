<?php

use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PelajaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    //Data Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Data Guru   
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::get('guru/create', [GuruController::class, 'create'])->name('guru.create');
    Route::post('guru', [GuruController::class, 'store'])->name('guru.store');
    Route::get('guru/{id_guru}/edit', [GuruController::class, 'edit'])->name('guru.edit'); 
    Route::put('guru/{id_guru}', [GuruController::class, 'update'])->name('guru.update'); 
    Route::delete('guru/{id_guru}', [GuruController::class, 'destroy'])->name('guru.destroy');
    
    //Data Pelajaran
    Route::get('/pelajaran', [PelajaranController::class, 'index'])->name('pelajaran.index');
    Route::get('pelajaran/create', [PelajaranController::class, 'create'])->name('pelajaran.create');
    Route::post('pelajaran', [PelajaranController::class, 'store'])->name('pelajaran.store');
    Route::get('pelajaran/{id_pelajaran}/edit', [PelajaranController::class, 'edit'])->name('pelajaran.edit'); 
    Route::put('pelajaran/{id_pelajaran}', [PelajaranController::class, 'update'])->name('pelajaran.update'); 
    Route::delete('pelajaran/{id_pelajaran}', [PelajaranController::class, 'destroy'])->name('pelajaran.destroy');

    //Data Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('siswa/{id_siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit'); 
    Route::put('siswa/{id_siswa}', [SiswaController::class, 'update'])->name('siswa.update'); 
    Route::delete('siswa/{id_siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    //Data Nilai
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('nilai/create', [NilaiController::class, 'create'])->name('nilai.create');
    Route::post('nilai', [NilaiController::class, 'store'])->name('nilai.store');
    Route::get('nilai/{id_nilai}/edit', [NilaiController::class, 'edit'])->name('nilai.edit'); 
    Route::put('nilai/{id_nilai}', [NilaiController::class, 'update'])->name('nilai.update'); 
    Route::delete('nilai/{id_nilai}', [NilaiController::class, 'destroy'])->name('nilai.destroy');
    
});

require __DIR__.'/auth.php';
