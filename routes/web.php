<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayfairController;

Route::get('/', function () {
    return view('presentation.dashboard');
})->name('dashboard');

Route::get('/simulator', function () {
    return view('welcome');
})->name('simulator');

// Aplikasi Utama
Route::post('/generate-matrix', [PlayfairController::class, 'generateMatrix'])->name('generate-matrix');
Route::get('/generate-matrix', function () { return redirect('/'); });

Route::post('/encrypt-message', [PlayfairController::class, 'encryptMessage'])->name('encrypt-message');
Route::get('/encrypt-message', function () { return redirect('/'); });

// Materi Presentasi
Route::get('/presentasi/sejarah', function () {
    return view('presentation.sejarah');
})->name('presentasi.sejarah');

Route::get('/presentasi/konsep', function () {
    return view('presentation.konsep');
})->name('presentasi.konsep');

Route::get('/presentasi/modulo', function () {
    return view('presentation.modulo');
})->name('presentasi.modulo');

Route::match(['get', 'post'], '/presentasi/modulo-enkripsi', [PlayfairController::class, 'presentasiModuloEnkripsi'])->name('presentasi.modulo_enkripsi');

Route::match(['get', 'post'], '/presentasi/modulo-dekripsi', [PlayfairController::class, 'presentasiModuloDekripsi'])->name('presentasi.modulo_dekripsi');
