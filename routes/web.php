<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/proseslogin', [AuthController::class, 'proseslogin'])->name('proseslogin');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard.dashboard')->name('dashboard');

    //Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.delete');

    //Mobil
    Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
    Route::get('/mobil/create', [MobilController::class, 'create'])->name('mobil.create');
    Route::post('/mobil/store', [MobilController::class, 'store'])->name('mobil.store');
    Route::get('/mobil/edit/{id}', [MobilController::class, 'edit'])->name('mobil.edit');
    Route::put('/mobil/update/{id}', [MobilController::class, 'update'])->name('mobil.update');
    Route::delete('/mobil/delete/{id}', [MobilController::class, 'destroy'])->name('mobil.delete');

    //Rental
    Route::get('/rental', [RentalController::class, 'index'])->name('rental.index');
    Route::get('/rental/create', [RentalController::class, 'create'])->name('rental.create');
    Route::post('/rental/store', [RentalController::class, 'store'])->name('rental.store');
    Route::put('/rental/selesai/{id}', [RentalController::class, 'selesai'])->name('rental.selesai');

    Route::post('/logout', [AuthController::class, 'proseslogout'])->name('logout');
});
