<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\JadwalDokterController;

// Redirect dari root ke halaman home
Route::get('/', function () {
    return redirect('/home');
});

// Halaman Home
Route::get('/home', function () {
    return view('home');
})->name('home');

// Resource Rekam Medis
Route::resource('rekam_medis', RekamMedisController::class);

// Resource Jadwal Dokter
Route::resource('jadwal-dokter', JadwalDokterController::class);
