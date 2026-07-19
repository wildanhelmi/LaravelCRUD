<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/profil', [ProfilController::class, 'index'])
     ->name('profil');

Route::get('/mahasiswa/{id}', [ProfilController::class, 'show'])
     ->name('mahasiswa.show');

Route::get('/tentang', [TentangController::class, 'index'])
     ->name('tentang');

// Satu baris ini mendaftarkan 7 route sekaligus
Route::resource('mahasiswas', MahasiswaController::class);