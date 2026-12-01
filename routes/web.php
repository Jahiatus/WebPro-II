<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/HalLogin', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/HalLogin', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $petugas = auth()->user()->load('jabatan');
        return "Selamat datang, {$petugas->nama_petugas} ({$petugas->jabatan->role})! 
                <form method='POST' action='" . route('logout') . "'>" . csrf_field() . "
                <button type='submit'>Logout</button></form>";
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});