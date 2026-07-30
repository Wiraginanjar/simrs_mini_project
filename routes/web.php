<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Homepage publik
Route::get('/', function () {
    return view('homepage');
})->name('home');

// Login (guest)
Route::get('/login', \App\Livewire\Auth\LoginForm::class)->name('login');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

// Semua rute di bawah ini wajib login
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', \App\Livewire\Dashboard\DashboardIndex::class)->name('dashboard');

    // Pasien
    Route::get('/pasien', \App\Livewire\Pasien\PasienIndex::class)->name('pasien.index');
    Route::get('/pasien/tambah', \App\Livewire\Pasien\PasienForm::class)->name('pasien.create');
    Route::get('/pasien/{pasien}/edit', \App\Livewire\Pasien\PasienForm::class)->name('pasien.edit');

    // Poli
    Route::get('/poli', \App\Livewire\Poli\PoliIndex::class)->name('poli.index');
    Route::get('/poli/tambah', \App\Livewire\Poli\PoliForm::class)->name('poli.create');
    Route::get('/poli/{poli}/edit', \App\Livewire\Poli\PoliForm::class)->name('poli.edit');

    // Dokter
    Route::get('/dokter', \App\Livewire\Dokter\DokterIndex::class)->name('dokter.index');
    Route::get('/dokter/tambah', \App\Livewire\Dokter\DokterForm::class)->name('dokter.create');
    Route::get('/dokter/{dokter}/edit', \App\Livewire\Dokter\DokterForm::class)->name('dokter.edit');

    // Jadwal Praktek
    Route::get('/jadwal', \App\Livewire\JadwalPraktek\JadwalIndex::class)->name('jadwal.index');
    Route::get('/jadwal/tambah', \App\Livewire\JadwalPraktek\JadwalForm::class)->name('jadwal.create');
    Route::get('/jadwal/{jadwalPraktek}/edit', \App\Livewire\JadwalPraktek\JadwalForm::class)->name('jadwal.edit');

    // Registrasi
    Route::get('/registrasi', \App\Livewire\Registrasi\RegistrasiForm::class)->name('registrasi.create');
    Route::get('/registrasi/riwayat', \App\Livewire\Registrasi\RegistrasiIndex::class)->name('registrasi.index');

    // User (kelola akun)
    Route::get('/user', \App\Livewire\User\UserIndex::class)->name('user.index');
    Route::get('/user/tambah', \App\Livewire\User\UserForm::class)->name('user.create');
    Route::get('/user/{user}/edit', \App\Livewire\User\UserForm::class)->name('user.edit');
});
