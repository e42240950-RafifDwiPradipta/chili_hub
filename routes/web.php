<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetaniPortalController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Publik (Tanpa Login)
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/harga-hari-ini', [PublicController::class, 'hargaHariIni'])->name('harga');
Route::get('/cara-kerja', [PublicController::class, 'caraKerja'])->name('cara-kerja');
Route::get('/untuk-petani', [PublicController::class, 'untukPetani'])->name('untuk-petani');
Route::post('/untuk-petani', [PublicController::class, 'kirimMinatPetani'])->name('untuk-petani.kirim');
Route::get('/untuk-pembeli', [PublicController::class, 'untukPembeli'])->name('untuk-pembeli');
Route::post('/untuk-pembeli', [PublicController::class, 'kirimMinatPembeli'])->name('untuk-pembeli.kirim');
Route::get('/tentang-kami', [PublicController::class, 'tentangKami'])->name('tentang');
Route::get('/faq-kontak', [PublicController::class, 'faqKontak'])->name('faq');

// 2. Autentikasi (Nomor HP + PIN 6 Digit)
Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
Route::post('/masuk', [AuthController::class, 'prosesMasuk'])->name('login.proses');
Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');

// 3. Portal Petani (Guard: petani)
Route::prefix('petani')->name('petani.')->middleware('auth:petani')->group(function () {
    Route::get('/beranda', [PetaniPortalController::class, 'beranda'])->name('beranda');
    Route::get('/resi', [PetaniPortalController::class, 'resi'])->name('resi');
    Route::get('/kuota-jadwal', [PetaniPortalController::class, 'kuotaJadwal'])->name('kuota');
    Route::get('/dijual-ke-mana', [PetaniPortalController::class, 'dijualKeMana'])->name('dijual');
    Route::get('/cara-hitung-harga', [PetaniPortalController::class, 'caraHitung'])->name('hitung');
    Route::get('/bantuan', [PetaniPortalController::class, 'bantuan'])->name('bantuan');
});

// 4. Halaman Admin & Staf Lapangan (Guard: web)
Route::prefix('admin')->name('admin.')->middleware('auth:web')->group(function () {
    Route::get('/dasbor', [AdminController::class, 'dasbor'])->name('dasbor');
    
    // Harga Pasar (Khusus Admin)
    Route::get('/harga-pasar', [AdminController::class, 'hargaPasar'])->name('harga');
    Route::post('/harga-pasar', [AdminController::class, 'simpanHargaPasar'])->name('harga.simpan');

    // Setoran (Admin & Staf Lapangan)
    Route::get('/setoran', [AdminController::class, 'setoran'])->name('setoran');
    Route::post('/setoran', [AdminController::class, 'simpanSetoran'])->name('setoran.simpan');
    Route::patch('/setoran/{setoran}/bayar', [AdminController::class, 'tandaiSetoranDibayar'])->name('setoran.bayar');

    // Penjualan & Alokasi FIFO
    Route::get('/penjualan', [AdminController::class, 'penjualan'])->name('penjualan');
    Route::post('/penjualan', [AdminController::class, 'simpanPenjualan'])->name('penjualan.simpan');

    // Piutang
    Route::get('/piutang', [AdminController::class, 'piutang'])->name('piutang');
    Route::patch('/piutang/{penjualan}/lunas', [AdminController::class, 'tandaiPiutangLunas'])->name('piutang.lunas');

    // Data Master & Laporan
    Route::get('/petani-poktan', [AdminController::class, 'petaniPoktan'])->name('petani');
    Route::post('/petani', [AdminController::class, 'simpanPetani'])->name('petani.simpan');
    Route::post('/petani/{petani}/reset-pin', [AdminController::class, 'resetPinPetani'])->name('petani.reset-pin');
    Route::post('/poktan', [AdminController::class, 'simpanPoktan'])->name('poktan.simpan');

    Route::get('/pembeli', [AdminController::class, 'pembeli'])->name('pembeli');
    Route::post('/pembeli', [AdminController::class, 'simpanPembeli'])->name('pembeli.simpan');

    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/ekspor-csv', [AdminController::class, 'eksporCsv'])->name('laporan.csv');

    Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan', [AdminController::class, 'simpanPengaturan'])->name('pengaturan.simpan');

    Route::get('/log-aktivitas', [AdminController::class, 'logAktivitas'])->name('log');
});