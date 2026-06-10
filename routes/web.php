<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;

// ============================================
// HALAMAN HOME & PROFIL
// ============================================

// Halaman Home
Route::get('/', function () {
    return view('home');
});

// Halaman Profil
Route::get('/profil', function () {
    return view('profil');
});


// ROUTE UNTUK FAKULTAS


// Halaman Fakultas
Route::get('/fakultas', [FakultasController::class, 'fakultas']);

// Route untuk menambah data Fakultas
Route::post('/tambahfakultas', [FakultasController::class, 'tambahfakultas'])->name('tambahfakultas');

// Route untuk Update (EDIT) Fakultas
Route::post('/fakultas/update/{id}', [FakultasController::class, 'update'])->name('fakultas.update');

// Route untuk Hapus (DELETE) Fakultas
Route::get('/fakultas/hapus/{id}', [FakultasController::class, 'hapus'])->name('fakultas.hapus');


// ROUTE UNTUK PRODI 


// Tampilkan halaman daftar Prodi
Route::get('/prodi', [ProdiController::class, 'prodi'])->name('prodi');

// Tampilkan halaman form tambah Prodi
Route::get('/prodi/tambah', [ProdiController::class, 'prodi_tambah'])->name('prodi.tambah');

// Proses simpan data Prodi baru
Route::post('/prodi/create', [ProdiController::class, 'prodi_create'])->name('prodi.create');

// Tampilkan halaman form edit Prodi
Route::get('/prodi/edit/{id}', [ProdiController::class, 'prodi_ubah'])->name('prodi.ubah');

// Proses update data Prodi
Route::post('/prodi/update/{id}', [ProdiController::class, 'prodi_update'])->name('prodi.update');


// Hapus data Prodi 
Route::get('/prodi/delete/{id}', [ProdiController::class, 'prodi_delete'])->name('prodi.hapus'); 

// Halaman Mahasiswa
Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});