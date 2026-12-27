<?php

use App\Http\Controllers\{AdminController, ApotekerController, AuthController, DokterController, PasienController, ResepsionisController, StrukController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::middleware('role:admin')->get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::middleware('role:pasien')->prefix('pasien')->name('pasien.')->controller(PasienController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/daftar', 'daftar')->name('daftar');
        Route::post('/bayar/{registrasi}', 'bayar')->name('bayar');
    });

    Route::middleware('role:resepsionis')->prefix('resepsionis')->name('resepsionis.')->controller(ResepsionisController::class)->group(function () {
        Route::get('/', 'antrian')->name('index');
        Route::patch('/antrian/{registrasi}', 'ubahStatus')->name('antrian.status');
        Route::get('/jadwal', 'jadwal')->name('jadwal');
        Route::get('/pasien', 'pasien')->name('pasien.index');
        Route::get('/pasien/baru', 'createPasien')->name('pasien.create');
        Route::post('/pasien', 'storePasien')->name('pasien.store');
        Route::get('/pasien/{pasien}', 'editPasien')->name('pasien.edit');
        Route::put('/pasien/{pasien}', 'updatePasien')->name('pasien.update');
        Route::post('/pasien/{pasien}/kunjungan', 'daftarKunjungan')->name('pasien.kunjungan');
        Route::get('/pembayaran', 'pembayaran')->name('pembayaran');
        Route::post('/pembayaran/tunai/{registrasi}', 'terimaTunai')->name('pembayaran.tunai');
        Route::patch('/pembayaran/{pembayaran}', 'verifikasi')->name('pembayaran.verifikasi');
    });

    Route::middleware('role:dokter')->prefix('dokter')->name('dokter.')->controller(DokterController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/mulai/{registrasi}', 'mulai')->name('mulai');
        Route::get('/periksa/{registrasi}', 'periksa')->name('periksa');
        Route::post('/periksa/{registrasi}', 'simpan')->name('simpan');
    });

    Route::middleware('role:apoteker')->prefix('apoteker')->name('apoteker.')->controller(ApotekerController::class)->group(function () {
        Route::get('/', 'resep')->name('index');
        Route::get('/resep/{resep}', 'detail')->name('resep');
        Route::post('/resep/{resep}', 'racik')->name('racik');
        Route::get('/obat', 'obat')->name('obat');
        Route::post('/restock', 'restock')->name('restock');
    });

    Route::get('/struk/pembayaran/{pembayaran}', [StrukController::class, 'pembayaran'])->middleware('role:pasien,resepsionis')->name('struk.pembayaran');
    Route::get('/struk/obat/{transaksi}', [StrukController::class, 'obat'])->middleware('role:pasien,apoteker')->name('struk.obat');
});
