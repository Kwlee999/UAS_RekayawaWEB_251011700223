<?php

use App\Http\Controllers\AplikasiMobileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/aplikasi', [HomeController::class, 'catalog'])->name('aplikasi.index');

Route::get('/aplikasi/{aplikasiMobile}', [HomeController::class, 'show'])->name('aplikasi.show');

Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/aplikasi-mobile/export-pdf', [AplikasiMobileController::class, 'exportPdf'])
        ->name('aplikasi-mobile.export-pdf');

    Route::resource('aplikasi-mobile', AplikasiMobileController::class);
});
