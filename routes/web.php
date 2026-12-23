<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\LahanPraktikController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('beranda');
Route::get('/profil', ProfilController::class)->name('profil');
Route::get('/program-studi', ProgramStudiController::class)->name('program-studi');
Route::get('/fasilitas', FasilitasController::class)->name('fasilitas');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/lahan-praktik', [LahanPraktikController::class, 'index'])->name('lahan-praktik.index');
Route::get('/lahan-praktik/{slug}', [LahanPraktikController::class, 'show'])->name('lahan-praktik.show');
