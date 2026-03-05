<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssetController;

// Update bagian ini: Logika redirect di halaman awal (root)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home'); // Jika sudah login, lempar ke Dashboard
    }
    return redirect()->route('login'); // Jika belum login, lempar ke Login
});

// Route Otentikasi (Login, Register, Lupa Password)
Auth::routes(['verify' => true]);

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Manajemen Profil (Update Nama & Password)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Manajemen Aset (CRUD: Create, Read, Update, Delete)
    Route::resource('assets', AssetController::class);
});
