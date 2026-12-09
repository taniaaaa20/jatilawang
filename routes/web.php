<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardPegawaiController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiRentalController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\MonitoringTransaksiController;


// ==========================================
// HALAMAN AWAL
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==========================================
// LOGIN DAN LOGOUT
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ==========================================
// DASHBOARD CUSTOMER (PUBLIK)
// ==========================================

Route::get('/customer', [CustomerController::class, 'index'])
    ->name('customer.dashboard');


// ==========================================
// KELOLA BARANG (KHUSUS PEGAWAI)
// ==========================================

Route::middleware('role:pegawai')->group(function () {

    Route::resource('barang', BarangController::class);

});


// ==========================================
// DATA PELANGGAN
// ==========================================

Route::middleware('role:pemilik,pegawai')->group(function () {

    Route::get('/pemilik/customer', [CustomerController::class, 'dataPelanggan'])
        ->name('customer.index');

    Route::post('/data-pelanggan', [CustomerController::class, 'store'])
        ->name('customer.store');

    Route::put('/data-pelanggan/{id}', [CustomerController::class, 'update'])
        ->name('customer.update');

    Route::delete('/data-pelanggan/{id}', [CustomerController::class, 'destroy'])
        ->name('customer.destroy');

});


// ==========================================
// FITUR KHUSUS PEMILIK
// ==========================================

Route::middleware('role:pemilik')->prefix('pemilik')->group(function () {

    // DASHBOARD PEMILIK
    Route::get('/dashboard', [DashboardPemilikController::class, 'index'])
        ->name('pemilik.dashboard');


    // KELOLA PEGAWAI
    Route::get('/pegawai', [PegawaiController::class, 'index'])
        ->name('pemilik.pegawai.index');

    Route::get('/pegawai/tambah', [PegawaiController::class, 'create'])
        ->name('pemilik.pegawai.create');

    Route::post('/pegawai', [PegawaiController::class, 'store'])
        ->name('pemilik.pegawai.store');

    Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])
        ->name('pemilik.pegawai.edit');

    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])
        ->name('pemilik.pegawai.update');

    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])
        ->name('pemilik.pegawai.destroy');


    // LAPORAN KEUANGAN
    Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
        ->name('pemilik.laporan-keuangan.index');


    // LAPORAN STOK
    Route::get('/laporan-stok', [LaporanStokController::class, 'index'])
        ->name('pemilik.laporan-stok.index');


    // MONITORING TRANSAKSI
    Route::get('/transaksi', [MonitoringTransaksiController::class, 'index'])
        ->name('pemilik.transaksi.index');


    // NOTA TRANSAKSI PEMILIK
    Route::get('/transaksi/{noNota}/nota', [MonitoringTransaksiController::class, 'nota'])
        ->name('pemilik.transaksi.nota');

});


// ==========================================
// FITUR KHUSUS PEGAWAI
// ==========================================

Route::middleware('role:pegawai')->prefix('pegawai')->group(function () {

    // DASHBOARD PEGAWAI
    Route::get('/dashboard', [DashboardPegawaiController::class, 'index'])
        ->name('pegawai.dashboard');


    // TRANSAKSI RENTAL
    Route::get('/transaksi', [TransaksiRentalController::class, 'index'])
        ->name('transaksi.index');

    Route::post('/transaksi', [TransaksiRentalController::class, 'store'])
        ->name('transaksi.store');

    Route::post('/transaksi/{noNota}/kembalikan', [TransaksiRentalController::class, 'kembalikan'])
        ->name('transaksi.kembalikan');

    Route::get('/transaksi/{noNota}/nota', [TransaksiRentalController::class, 'nota'])
        ->name('transaksi.nota');

});
