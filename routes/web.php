<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KajianRutinController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\InfaqController;
use App\Http\Controllers\PendaftarDonaturTetapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/kajian-rutin', [KajianRutinController::class, 'index'])
    ->name('kajian-rutin');

Route::get('/event', [EventController::class, 'index'])
    ->name('event');

Route::get('/event/{event}/daftar', [EventController::class, 'create'])
    ->name('event.daftar');

Route::post('/event/{event}/daftar', [EventController::class, 'store'])
    ->name('event.daftar.store');

Route::get('/berita/{berita}', [BeritaController::class, 'show'])
    ->name('berita.show');

Route::get('/berita', [BeritaController::class, 'index'])
    ->name('berita.index');

Route::get('/berita/{berita}', [BeritaController::class, 'show'])
    ->name('berita.show');

Route::get('/infaq-sekarang/{program?}', [InfaqController::class, 'index'])
    ->name('infaq.sekarang');

Route::post('/infaq-sekarang/{program?}', [InfaqController::class, 'store'])
    ->name('infaq.sekarang.store');

Route::get('/pendaftar-donatur-tetap', [PendaftarDonaturTetapController::class, 'index'])
    ->name('pendaftar-donatur-tetap.index');

Route::post('/pendaftar-donatur-tetap', [PendaftarDonaturTetapController::class, 'store'])
    ->name('pendaftar-donatur-tetap.store');


//rename slug

Route::get('/donasi/{program?}', [InfaqController::class, 'index'])
    ->name('donasi.index');

Route::post('/donasi/{program?}', [InfaqController::class, 'store'])
    ->name('donasi.store');
    
Route::get('/buka-puasa/{program?}', [InfaqController::class, 'index'])
    ->name('buka-puasa.index');

Route::post('/buka-puasa/{program?}', [InfaqController::class, 'store'])
    ->name('buka-puasa.store');

Route::get('/operasional-dakwah/{program?}', [InfaqController::class, 'index'])
    ->name('operasional-dakwah.index');

Route::post('/operasional-dakwah/{program?}', [InfaqController::class, 'store'])
    ->name('operasional-dakwah.store');

Route::get('/donatur-tetap', [PendaftarDonaturTetapController::class, 'index'])
    ->name('donatur-tetap.index');

Route::post('/donatur-tetap', [PendaftarDonaturTetapController::class, 'store'])
    ->name('donatur-tetap.store');