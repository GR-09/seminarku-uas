<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KategoriEventController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Peserta\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route Admin (khusus role admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalEvent = \App\Models\Event::count();
        $totalPeserta = \App\Models\Peserta::count();
        $totalPendaftaran = \App\Models\Pendaftaran::count();
        $pendapatanValid = \App\Models\Pembayaran::where('status_verifikasi', 'valid')->sum('jumlah_bayar');

        return view('admin.dashboard', compact(
            'totalEvent',
            'totalPeserta',
            'totalPendaftaran',
            'pendapatanValid'
        ));
    })->name('dashboard');

    Route::resource('kategori', KategoriEventController::class);
    Route::resource('events', EventController::class);

    // Verifikasi Pendaftaran & Pembayaran
    Route::get('/pendaftarans', [PendaftaranController::class, 'adminIndex'])->name('pendaftarans.index');
    Route::post('/pembayarans/{pembayaran}/verifikasi', [PendaftaranController::class, 'verifikasi'])->name('pembayarans.verifikasi');
});

// Route Peserta (khusus role peserta)
Route::middleware(['auth', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/dashboard', function () {
        return view('peserta.dashboard');
    })->name('dashboard');

    Route::get('/events', [PendaftaranController::class, 'listEvents'])->name('events.index');
    Route::post('/events/{event}/daftar', [PendaftaranController::class, 'daftar'])->name('events.daftar');
    Route::get('/pendaftarans', [PendaftaranController::class, 'index'])->name('pendaftarans.index');
    Route::post('/pendaftarans/{pendaftaran}/bayar', [PendaftaranController::class, 'uploadBukti'])->name('pendaftarans.bayar');
});